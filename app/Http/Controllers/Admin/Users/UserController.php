<?php

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\StoryAccessEmailOtp;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }

        // Filter by status:
        // - is_active=true  -> đang hoạt động (deleted_at IS NULL)
        // - is_active=false -> ngừng hoạt động (chỉ user đã bị xoá mềm)
        // - không truyền    -> mặc định SoftDeletes: chỉ user chưa xoá
        if ($request->has('is_active') && $request->get('is_active') !== '') {
            if ($request->boolean('is_active')) {
                $query->whereNull('deleted_at');
            } else {
                $query->onlyTrashed();
            }
        }

        // Sorting
        $sort = $request->get('sort', 'created_at_desc');
        switch ($sort) {
            case 'created_at_asc':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'email_asc':
                $query->orderBy('email', 'asc');
                break;
            case 'email_desc':
                $query->orderBy('email', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $users = $query->paginate(15)->withQueryString();

        // Gắn email user đã xác thực qua OTP (chưa kích hoạt) để admin biết sẽ đổi email nào khi bấm "Kích hoạt".
        $userIds = collect($users->items())->pluck('id')->all();
        $latestVerifiedEmails = StoryAccessEmailOtp::query()
            ->select('user_id', 'email', 'consumed_at')
            ->whereIn('user_id', $userIds)
            ->whereNotNull('consumed_at')
            ->orderByDesc('consumed_at')
            ->get()
            ->groupBy('user_id')
            ->map(fn ($items) => $items->first()->email);

        $users->getCollection()->transform(function (User $user) use ($latestVerifiedEmails) {
            $user->setAttribute(
                'pending_verified_email',
                $latestVerifiedEmails->get($user->id)
            );

            return $user;
        });

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'type', 'is_active', 'sort']),
        ]);
    }

    public function create()
    {
        $provinces = Province::orderBy('name')->get();
        $wards = Ward::orderBy('name')->get();

        return Inertia::render('Admin/Users/Create', [
            'provinces' => $provinces,
            'wards' => $wards,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'type' => 'required|integer|in:1,2,3',
            'address' => 'nullable|string|max:500',
            'province_id' => 'nullable|exists:provinces,id',
            'ward_id' => 'nullable|exists:wards,id',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['is_active'] = true;

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Người dùng đã được tạo thành công.');
    }

    public function show(User $user)
    {
        return Inertia::render('Admin/Users/Show', compact('user'));
    }

    public function edit(User $user)
    {
        $provinces = Province::orderBy('name')->get();
        $wards = Ward::orderBy('name')->get();

        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
            'provinces' => $provinces,
            'wards' => $wards,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'type' => 'required|integer|in:1,2,3',
            'address' => 'nullable|string|max:500',
            'province_id' => 'nullable|exists:provinces,id',
            'ward_id' => 'nullable|exists:wards,id',
            'is_active' => 'boolean',
            'is_manual_verify' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Người dùng đã được cập nhật thành công.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Người dùng đã được xóa thành công.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'kích hoạt' : 'vô hiệu hóa';

        return redirect()->route('admin.users.index')
            ->with('success', "Người dùng đã được {$status}.");
    }

    public function resetPassword(User $user)
    {
        $newPassword = 'password123'; // In production, generate a secure random password
        $user->update(['password' => bcrypt($newPassword)]);

        return redirect()->route('admin.users.index')
            ->with('success', "Mật khẩu đã được đặt lại thành: {$newPassword}");
    }

    /**
     * Admin kích hoạt thủ công cho user (cho phép truy cập /stories/*).
     * - Yêu cầu user đã xác thực OTP email (email_verified_at != null).
     * - Tại bước này mới đẩy email mà user đã verify (story_access_email_otps.email)
     *   vào users.email, đồng thời bật is_manual_verify = true.
     */
    public function activate(User $user): RedirectResponse
    {
        if ($user->email_verified_at === null) {
            return back()
                ->with('error', 'Người dùng chưa xác thực email, không thể kích hoạt.');
        }

        $verifiedOtp = StoryAccessEmailOtp::query()
            ->where('user_id', $user->id)
            ->whereNotNull('consumed_at')
            ->orderByDesc('consumed_at')
            ->first();

        $verifiedEmail = $verifiedOtp?->email;

        if ($verifiedEmail !== null
            && strcasecmp((string) $user->email, $verifiedEmail) !== 0
        ) {
            $taken = User::query()
                ->where('email', $verifiedEmail)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($taken) {
                return back()
                    ->with('error', "Email user đã xác thực ({$verifiedEmail}) hiện đã được tài khoản khác sử dụng, không thể kích hoạt.");
            }
        }

        DB::transaction(function () use ($user, $verifiedEmail): void {
            if ($verifiedEmail !== null
                && strcasecmp((string) $user->email, $verifiedEmail) !== 0
            ) {
                $user->email = $verifiedEmail;
            }

            $user->is_manual_verify = true;
            $user->save();
        });

        return back()
            ->with('success', "Đã kích hoạt người dùng: {$user->email}");
    }

    /**
     * Đăng nhập session với tư cách user được chọn (chỉ admin). Lưu admin gốc để có thể thoát proxy.
     */
    public function proxyLogin(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        if ($actor === null || ! $actor->isAdmin()) {
            abort(403);
        }

        if ($user->id === $actor->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Không thể proxy login chính tài khoản đang dùng.');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Không thể proxy login tài khoản admin.');
        }

        if (Schema::hasColumn($user->getTable(), 'is_active') && $user->is_active === false) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tài khoản đang ngừng hoạt động, không thể proxy login.');
        }

        $impersonatorId = $actor->id;

        Auth::login($user);
        $request->session()->put('impersonator_id', $impersonatorId);
        $request->session()->regenerate();

        return redirect()->route('home.page')
            ->with('success', 'Đã đăng nhập proxy theo email: '.$user->email);
    }
}
