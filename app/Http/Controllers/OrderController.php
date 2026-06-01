<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Services\SepayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use SePay\Exceptions\ValidationException as SePayValidationException;

class OrderController extends Controller
{
    public function __construct(
        private readonly SepayService $sepayService,
    ) {}

    /**
     * POST /api/orders/checkout?type=game&slug=...
     * Query params (future types may add different keys).
     */
    public function checkout(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'string', 'in:math,course,book'],
            'slug' => ['required_if:type,game', 'string'],
            'plan' => ['required_if:type,math', 'string', 'in:6m,1y,lifetime'],
            'sale_off' => ['sometimes', 'boolean'],
            'return_to' => ['nullable', 'string', 'max:2048'],
        ]);

        return match ($data['type']) {
            'math' => $this->createForGameSlug(
                $request,
                (string) $data['slug'],
                (string) ($data['plan'] ?? 'lifetime'),
                (bool) ($data['sale_off'] ?? false),
            ),
            default => response()->json(['message' => 'Unsupported order type'], 422),
        };
    }

    private function createForGame(Request $request, Game $game, string $plan, bool $saleOff = false): JsonResponse
    {
        return $this->createForOrderable(
            request: $request,
            orderable: $game,
            amount: $this->resolveGameAmountVnd($game, $plan, $saleOff),
            description: 'Pay to unlock game: '.$game->slug,
            meta: ['game_slug' => $game->slug, 'plan' => $plan, 'sale_off' => $saleOff],
            nextUrl: route('maths.show', ['game' => $game->slug]),
        );
    }

    public function status(Request $request, Order $order): JsonResponse
    {
        abort_if((string) $order->user_id !== (string) $request->user()->id, 403);

        // Auto-expire PENDING orders.
        if ($order->status === 'PENDING' && $order->expires_at instanceof Carbon && $order->expires_at->isPast()) {
            $order->status = 'EXPIRED';
            $order->save();
        }

        return response()->json([
            'id' => $order->getKey(),
            'status' => $order->status,
            'paid_at' => optional($order->paid_at)->toISOString(),
            'expires_at' => optional($order->expires_at)->toISOString(),
        ]);
    }

    private function createForGameSlug(Request $request, string $slug, string $plan, bool $saleOff = false): JsonResponse
    {
        $game = Game::query()->where('slug', $slug)->firstOrFail();

        return $this->createForGame($request, $game, $plan, $saleOff);
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function createForOrderable(
        Request $request,
        mixed $orderable,
        float $amount,
        string $description,
        array $meta,
        string $nextUrl,
    ): JsonResponse {
        $user = $request->user();

        $expireMinutes = (int) config('sepay.payment_expire_minutes', 15);
        $now = now();
        $expiresAt = $now->copy()->addMinutes(max(1, $expireMinutes));

        // Reuse an existing non-expired PENDING order if any.
        $existing = Order::query()
            ->where('user_id', $user->id)
            ->where('orderable_type', $orderable->getMorphClass())
            ->where('orderable_id', $orderable->getKey())
            ->where('status', 'PENDING')
            ->where('amount', (float) round($amount))
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
            })
            ->latest('created_at')
            ->first();

        $order = $existing ?: Order::create([
            'user_id' => $user->id,
            'orderable_type' => $orderable->getMorphClass(),
            'orderable_id' => $orderable->getKey(),
            'invoice_number' => $this->newInvoiceNumber(),
            'status' => 'PENDING',
            'currency' => 'VND',
            'amount' => $amount,
            'description' => $description,
            'meta' => $meta,
            'expires_at' => $expiresAt,
        ]);

        $payload = [
            'order' => [
                'id' => $order->getKey(),
                'invoice_number' => $order->invoice_number,
                'status' => $order->status,
                'currency' => $order->currency,
                'amount' => $order->amount,
                'expires_at' => optional($order->expires_at)->toISOString(),
            ],
            'poll_interval_ms' => (int) config('sepay.frontend_payment_poll_interval_ms', 5000),
        ];

        try {
            $returnTo = $this->sanitizeReturnToUrl((string) $request->input('return_to', ''));
            $checkout = $this->sepayService->buildPaymentGatewayCheckout(
                invoiceNumber: $order->invoice_number,
                amountVnd: (int) round((float) $order->amount),
                description: (string) ($order->description ?? 'Payment'),
                customerId: (string) $user->id,
                nextReturnUrl: $nextUrl,
                returnToUrl: $returnTo,
            );

            if ($checkout !== null) {
                $payload['sepay_checkout'] = [
                    'action_url' => $checkout['action_url'],
                    'fields' => $checkout['fields'],
                ];
                $payload['qr'] = null;

                return response()->json($payload, 201);
            }
        } catch (SePayValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        // SePay static QR (https://qr.sepay.vn/img) when Payment Gateway checkout is not used.
        $bankCode = (string) config('sepay.qr_bank_code', '');
        $accountNumber = (string) config('sepay.qr_account_number', '');
        $accountName = (string) config('sepay.qr_account_name', '');

        $qrImageUrl = null;
        if ($bankCode !== '' && $accountNumber !== '') {
            $qrImageUrl = $this->sepayService->buildQrUrl($order->invoice_number, (float) $order->amount);
        }

        $payload['qr'] = [
            'provider' => 'sepay',
            'bank_code' => $bankCode,
            'bank_name' => (string) config('sepay.qr_bank_name', ''),
            'account_number' => $accountNumber,
            'account_name' => $accountName,
            'transfer_content' => $order->invoice_number,
            'qr_image_url' => $qrImageUrl,
        ];

        $payload['sepay_checkout'] = null;

        return response()->json($payload, 201);
    }

    /**
     * Only allow returning to current app (absolute URL).
     * Frontend can pass window.location.href; we normalize and validate it.
     */
    private function sanitizeReturnToUrl(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }

        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl === '') {
            return null;
        }

        // Accept relative paths like "/maths" or "/maths#pricing"
        if (str_starts_with($raw, '/')) {
            return $appUrl.$raw;
        }

        // Accept only absolute URLs within the same app.
        if (! filter_var($raw, FILTER_VALIDATE_URL)) {
            return null;
        }
        if (! str_starts_with($raw, $appUrl)) {
            return null;
        }

        return $raw;
    }

    private function resolveGameAmountVnd(Game $game, string $plan, bool $saleOff = false): float
    {
        $lifetimeAmount = $saleOff ? 360000 : 690000;

        $planMap = [
            '6m' => 290000,
            '1y' => 490000,
            'lifetime' => $lifetimeAmount,
        ];
        if (array_key_exists($plan, $planMap)) {
            return (float) $planMap[$plan];
        }

        $fixed = (int) config('sepay.fixed_payment_amount_vnd', 0);
        if ($fixed > 0) {
            return (float) $fixed;
        }

        $price = (float) ($game->price ?? 0);
        if ($price > 0) {
            return $price;
        }

        return (float) config('sepay.default_game_amount_vnd', 10000);
    }

    private function newInvoiceNumber(): string
    {
        if (config('sepay.test_invoice_use_timestamp')) {
            return 'INV-'.time();
        }

        return 'INV-'.(string) Str::ulid();
    }
}

