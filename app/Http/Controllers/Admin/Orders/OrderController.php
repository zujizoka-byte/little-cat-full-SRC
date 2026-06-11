<?php

namespace App\Http\Controllers\Admin\Orders;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderPackageExpiryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderPackageExpiryService $packageExpiry,
    ) {}

    public function index(Request $request): Response
    {
        $query = Order::query()
            ->with(['user:id,name,email', 'orderable'])
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = (string) $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('email', 'like', '%'.$search.'%')
                            ->orWhere('name', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->get('status'));
        }

        $orders = $query->paginate(20)->withQueryString();

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => $request->only(['search', 'status']),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Orders/Create', [
            'games' => Game::query()
                ->orderBy('name')
                ->get(['id', 'slug', 'name', 'price']),
            'statusOptions' => $this->statusOptions(),
            'planOptions' => $this->packageExpiry->planOptions(),
        ]);
    }

    public function edit(Order $order): Response
    {
        $order->load(['user:id,name,email', 'orderable']);

        return Inertia::render('Admin/Orders/Edit', [
            'order' => $order,
            'games' => Game::query()
                ->orderBy('name')
                ->get(['id', 'slug', 'name', 'price']),
            'statusOptions' => $this->statusOptions(),
            'planOptions' => $this->packageExpiry->planOptions(),
        ]);
    }

    /**
     * JSON search for order form (avoid loading thousands of users).
     */
    public function searchUsers(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        if ($q === '') {
            return response()->json(['users' => []]);
        }

        if (strlen($q) < 2 && ! ctype_digit($q)) {
            return response()->json(['users' => []]);
        }

        $users = User::query()
            ->where(function ($w) use ($q) {
                $w->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%')
                    ->orWhere('phone', 'like', '%'.$q.'%');
                if (ctype_digit($q)) {
                    $w->orWhere('id', (int) $q);
                }
            })
            ->orderBy('name')
            ->limit(25)
            ->get(['id', 'name', 'email']);

        return response()->json(['users' => $users]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'game_id' => ['required', 'exists:games,id'],
            'amount' => ['required', 'numeric'],
            'status' => ['required', 'string', 'in:PENDING,PAID,EXPIRED'],
            'currency' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:500'],
            'paid_at' => ['nullable', 'date'],
            'plan' => ['required', 'string', 'in:1y,2y,lifetime'],
            'meta' => ['nullable', 'string'],
        ]);

        $game = Game::query()->findOrFail($validated['game_id']);
        $amount = (float) $validated['amount'];

        $meta = $this->parseMetaInput($validated['meta'] ?? null);
        if ($meta === false) {
            return redirect()->back()->withErrors([
                'meta' => 'Meta phải là JSON hợp lệ.',
            ])->withInput();
        }

        $meta = $this->mergeOrderMeta(
            $meta,
            $game,
            $validated['plan'] ?? null,
        );

        $paidAtInput = $validated['paid_at'] ?? null;

        $anchor = $paidAtInput !== null
            ? Carbon::parse($paidAtInput)
            : now();

        $expiresAt = $anchor->copy()->addMinutes(15);

        if ($validated['status'] === 'PAID') {
            $paidAt = $paidAtInput !== null
                ? Carbon::parse($paidAtInput)
                : now();
        } else {
            $paidAt = null;
        }

        $currency = $validated['currency'] ?? 'VND';
        $description = $validated['description'] ?? ('Thanh toán game: '.$game->slug);

        $order = new Order([
            'user_id' => (int) $validated['user_id'],
            'orderable_type' => $game->getMorphClass(),
            'orderable_id' => $game->getKey(),
            'invoice_number' => $this->newInvoiceNumber(),
            'status' => $validated['status'],
            'currency' => $currency,
            'amount' => $amount,
            'description' => $description,
            'meta' => $meta,
            'expires_at' => $expiresAt,
            'paid_at' => $paidAt,
        ]);

        $this->syncPlanExpiry($order, $paidAt);
        $order->save();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Đã tạo đơn hàng.');
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'game_id' => ['required', 'exists:games,id'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'status' => ['required', 'string', 'in:PENDING,PAID,EXPIRED'],
            'currency' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:500'],
            'paid_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'plan' => ['nullable', 'string', 'in:1y,2y,lifetime'],
            'meta' => ['nullable', 'string'],
        ]);

        $game = Game::query()->findOrFail($validated['game_id']);

        $meta = $this->parseMetaInput($validated['meta'] ?? null);
        if ($meta === false) {
            return redirect()->back()->withErrors([
                'meta' => 'Meta phải là JSON hợp lệ.',
            ])->withInput();
        }

        $meta = $this->mergeOrderMeta(
            $meta,
            $game,
            $validated['plan'] ?? null,
        );

        $paidAtInput = $validated['paid_at'] ?? null;
        $paidAt = $validated['status'] === 'PAID'
            ? ($paidAtInput !== null ? Carbon::parse($paidAtInput) : ($order->paid_at ?? now()))
            : null;

        $expiresAtInput = $validated['expires_at'] ?? null;
        $expiresAt = $expiresAtInput !== null
            ? Carbon::parse($expiresAtInput)
            : (($order->expires_at ?? now())->copy()->addMinutes(15));

        $order->fill([
            'user_id' => (int) $validated['user_id'],
            'orderable_type' => $game->getMorphClass(),
            'orderable_id' => $game->getKey(),
            'status' => $validated['status'],
            'currency' => $validated['currency'] ?? 'VND',
            'amount' => (float) $validated['amount'],
            'description' => $validated['description'] ?? ('Thanh toán game: '.$game->slug),
            'meta' => $meta,
            'expires_at' => $expiresAt,
            'paid_at' => $paidAt,
        ]);

        $this->syncPlanExpiry($order, $paidAt);
        $order->save();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Đã cập nhật đơn hàng.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:PENDING,PAID,EXPIRED'],
        ]);

        $order->status = $validated['status'];

        if ($validated['status'] === 'PAID') {
            if ($order->paid_at === null) {
                $order->paid_at = now();
            }
            $this->syncPlanExpiry($order);
        } else {
            $order->paid_at = null;
            $order->plan_expires_at = null;
        }

        $order->save();

        return redirect()
            ->back()
            ->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Đã xoá đơn hàng.');
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function statusOptions(): array
    {
        return [
            ['value' => 'PENDING', 'label' => 'Chờ thanh toán'],
            ['value' => 'PAID', 'label' => 'Đã thanh toán'],
            ['value' => 'EXPIRED', 'label' => 'Hết hạn'],
        ];
    }

    private function newInvoiceNumber(): string
    {
        if (config('sepay.test_invoice_use_timestamp')) {
            return 'INV-'.time();
        }

        return 'INV-'.(string) Str::ulid();
    }

    /**
     * @return array<string, mixed>|null|false
     */
    private function parseMetaInput(?string $metaRaw): array|null|false
    {
        $metaRaw = trim((string) ($metaRaw ?? ''));
        if ($metaRaw === '') {
            return null;
        }

        $decoded = json_decode($metaRaw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * @param  array<string, mixed>|null  $meta
     * @return array<string, mixed>
     */
    private function mergeOrderMeta(?array $meta, Game $game, ?string $plan): array
    {
        $meta = $meta ?? [];
        $meta['game_slug'] = $game->slug;
        $meta['source'] = $meta['source'] ?? 'admin';

        if ($plan !== null && $plan !== '') {
            $meta['plan'] = $plan;
        }

        return $meta;
    }

    private function syncPlanExpiry(Order $order, ?Carbon $paidAt = null): void
    {
        if ($order->status !== 'PAID') {
            $order->plan_expires_at = null;

            return;
        }

        $this->packageExpiry->applyPlanExpiryOnPaid($order, $paidAt);
    }

}
