<?php

namespace App\Http\Controllers\Admin\StoryAccess;

use App\Http\Controllers\Controller;
use App\Models\StoryAccessEmailOtp;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerifiedOtpController extends Controller
{
    /**
     * Danh sách tất cả OTP đã consumed (user đã xác thực email qua OTP).
     */
    public function index(Request $request): Response
    {
        $query = StoryAccessEmailOtp::query()
            ->with(['user:id,name,email,is_manual_verify,created_at'])
            ->whereNotNull('consumed_at');

        if ($request->filled('search')) {
            $search = (string) $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $status = (string) $request->get('status');
            if ($status === 'pending') {
                $query->whereHas('user', fn ($q) => $q->where('is_manual_verify', false));
            } elseif ($status === 'activated') {
                $query->whereHas('user', fn ($q) => $q->where('is_manual_verify', true));
            }
        }

        $otps = $query->orderByDesc('consumed_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/StoryAccess/VerifiedOtps/Index', [
            'otps' => $otps,
            'filters' => $request->only(['search', 'status']),
        ]);
    }
}
