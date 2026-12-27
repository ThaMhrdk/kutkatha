<?php

namespace App\Http\Controllers\Api;

use App\Models\ModerationLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModerationLogController extends ApiController
{
    /**
     * Return paginated Admin moderation & verification audit logs.
     */
    public function index(Request $request): JsonResponse
    {
        $query = ModerationLog::with('admin:id,name,email')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->paginate($this->resolvePerPage($request, 20));

        return $this->paginated($logs, 'Riwayat log moderasi admin berhasil diambil.');
    }
}
