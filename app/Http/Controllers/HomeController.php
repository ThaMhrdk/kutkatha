<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Psikolog;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $psikologs = Psikolog::with('user')
            ->where('verification_status', 'verified')
            ->take(6)
            ->get();

        $articles = Article::with('author')
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $campaigns = Campaign::active()
            ->featured()
            ->latest()
            ->take(3)
            ->get();

        $apkFilename = (string) config('services.mobile_app.apk_filename', 'Kutkatha-Mobile-v1.0.0.apk');
        $apkPath = public_path('downloads/' . $apkFilename);
        $apkReady = is_file($apkPath);
        $downloadUrl = trim((string) config('services.mobile_app.download_url', ''));

        $mobileApp = [
            'version' => (string) config('services.mobile_app.version', '1.0.0'),
            'filename' => $apkFilename,
            'apk_ready' => $apkReady,
            'size_mb' => $apkReady ? number_format(filesize($apkPath) / 1048576, 1) : null,
            'has_external_url' => $downloadUrl !== '',
        ];

        return view('home', compact('psikologs', 'articles', 'campaigns', 'mobileApp'));
    }

    public function downloadMobileApp()
    {
        $apkFilename = (string) config('services.mobile_app.apk_filename', 'Kutkatha-Mobile-v1.0.0.apk');
        $apkPath = public_path('downloads/' . $apkFilename);

        if (is_file($apkPath)) {
            return response()->download($apkPath, $apkFilename, [
                'Content-Type' => 'application/vnd.android.package-archive',
            ]);
        }

        $externalUrl = trim((string) config('services.mobile_app.download_url', ''));
        if ($externalUrl !== '') {
            return redirect()->away($externalUrl);
        }

        return redirect()->route('home')->with(
            'info',
            'Berkas instalasi Android (APK) Kutkatha Mobile sedang disiapkan oleh administrator server. Silakan coba kembali beberapa saat lagi.'
        );
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:2000',
        ]);

        Log::info('Contact inquiry received', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message_length' => mb_strlen($validated['message']),
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Tim Kutkatha akan segera menghubungi Anda.');
    }

    public function campaigns()
    {
        $campaigns = Campaign::active()
            ->latest()
            ->paginate(12);

        $featuredCampaigns = Campaign::active()
            ->featured()
            ->take(3)
            ->get();

        return view('campaigns.index', compact('campaigns', 'featuredCampaigns'));
    }

    public function campaignShow(Campaign $campaign)
    {
        $user = Auth::user();
        $canPreview = $user && in_array($user->role, ['admin', 'pemerintah'], true);
        $isActive = $campaign->isActive();

        if (!$isActive && !$canPreview) {
            abort(404);
        }

        if ($isActive) {
            $campaign->increment('views_count');
        }

        $relatedCampaigns = Campaign::active()
            ->where('id', '!=', $campaign->id)
            ->where('category', $campaign->category)
            ->take(3)
            ->get();

        return view('campaigns.show', compact('campaign', 'relatedCampaigns'));
    }
}
