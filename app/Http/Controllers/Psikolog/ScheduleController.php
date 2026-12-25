<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ScheduleController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $psikolog = Auth::user()->psikolog;

        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }

        $query = Schedule::where('psikolog_id', $psikolog->id)
            ->with('bookings.user');

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        if ($request->filled('type')) {
            $query->where('consultation_type', $request->type);
        }

        $schedules = $query->orderBy('date', 'desc')
            ->orderBy('start_time')
            ->paginate(15);

        return view('psikolog.schedule.index', compact('schedules'));
    }

    public function create()
    {
        return view('psikolog.schedule.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'consultation_type' => 'required|in:online,offline,chat',
            'location' => 'required_if:consultation_type,offline|nullable|string',
        ]);

        $psikolog = Auth::user()->psikolog;

        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }

        if (!$psikolog->isVerified()) {
            return back()->with('error', 'Akun psikolog Anda belum diverifikasi oleh admin sehingga belum dapat menambahkan jadwal praktik.');
        }

        // Check for strict overlapping schedules (adjacent 09:00-10:00 and 10:00-11:00 are allowed)
        if ($this->hasScheduleOverlap($psikolog->id, $request->date, $request->start_time, $request->end_time)) {
            return back()->with('error', 'Jadwal bertumpuk dengan jadwal yang sudah ada.')
                ->withInput();
        }

        Schedule::create([
            'psikolog_id' => $psikolog->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'consultation_type' => $request->consultation_type,
            'location' => $request->location,
            'is_available' => true,
        ]);

        return redirect()->route('psikolog.schedule.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $this->authorize('update', $schedule);

        return view('psikolog.schedule.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $this->authorize('update', $schedule);

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'consultation_type' => 'required|in:online,offline,chat',
            'location' => 'required_if:consultation_type,offline|nullable|string',
        ]);

        if ($schedule->isBooked()) {
            return back()->with('error', 'Tidak dapat mengubah jadwal yang sudah dibooking.');
        }

        if ($this->hasScheduleOverlap(
            (int) $schedule->psikolog_id,
            $request->date,
            $request->start_time,
            $request->end_time,
            (int) $schedule->id
        )) {
            return back()->with('error', 'Jadwal bertumpuk dengan jadwal yang sudah ada.')
                ->withInput();
        }

        $schedule->update([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'consultation_type' => $request->consultation_type,
            'location' => $request->location,
        ]);

        return redirect()->route('psikolog.schedule.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $this->authorize('delete', $schedule);

        if ($schedule->isBooked()) {
            return back()->with('error', 'Tidak dapat menghapus jadwal yang sudah dibooking.');
        }

        $schedule->delete();

        return redirect()->route('psikolog.schedule.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Memeriksa irisan waktu jadwal praktik secara ketat (slot berurutan diperbolehkan).
     */
    private function hasScheduleOverlap(
        int $psikologId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreScheduleId = null
    ): bool {
        $newStart = date('H:i:s', strtotime($startTime));
        $newEnd = date('H:i:s', strtotime($endTime));

        return Schedule::where('psikolog_id', $psikologId)
            ->whereDate('date', $date)
            ->when($ignoreScheduleId !== null, fn ($q) => $q->where('id', '!=', $ignoreScheduleId))
            ->get(['id', 'start_time', 'end_time'])
            ->contains(function (Schedule $existing) use ($newStart, $newEnd): bool {
                $existingStart = date('H:i:s', strtotime((string) $existing->start_time));
                $existingEnd = date('H:i:s', strtotime((string) $existing->end_time));

                return $existingStart < $newEnd && $existingEnd > $newStart;
            });
    }
}
