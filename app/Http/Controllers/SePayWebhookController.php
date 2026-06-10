<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Services\OrderPackageExpiryService;
use App\Services\SepayService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SePayWebhookController extends Controller
{
    public const CHANNEL_BANK_HUB = 'bank_hub';

    public const CHANNEL_PG_IPN = 'pg_ipn';

    public function __construct(
        private readonly SepayService $sepay,
        private readonly OrderPackageExpiryService $packageExpiry,
    ) {}

    /**
     * SePay Bank Hub: inbound transfer notifications (QR / VA matching).
     */
    public function handle(Request $request): JsonResponse
    {
        $unauthorized = $this->sepay->webhookUnauthorizedResponse($request);
        if ($unauthorized !== null) {
            return $unauthorized;
        }

        $data = $request->all();

        $transferType = $this->sepay->extractTransferType($data);
        if ($transferType !== '' && $transferType !== 'in') {
            return response()->json(['success' => true], 200);
        }

        $dedupeKey = $this->bankHubDedupeKey($data);
        $replay = $this->respondIfTransactionReplay(self::CHANNEL_BANK_HUB, $dedupeKey);
        if ($replay !== null) {
            return $replay;
        }

        $content = (string) ($this->sepay->extractTransactionContent($data) ?? '');
        $amount = (int) round($this->sepay->extractAmountIn($data));
        $providerPaymentId = (string) ($this->sepay->extractTransactionId($data) ?? '');
        if ($providerPaymentId === '') {
            $providerPaymentId = $this->sepay->buildTransactionKey($data);
        }

        $accountNumber = $this->sepay->extractAccountNumber($data);

        // Match INV-<ULID> or INV-<unix timestamp> (test mode).
        $invoice = null;
        if (preg_match('/\bINV-(?:[0-9A-HJKMNP-TV-Z]{26}|\d{10,13})\b/', $content, $m)) {
            $invoice = $m[0];
        }

        if (! $invoice) {
            return $this->storeTransactionAndRespond(self::CHANNEL_BANK_HUB, $dedupeKey, [
                'order_id' => null,
                'payment_id' => null,
                'invoice_number' => null,
                'provider_event' => 'NO_INVOICE_IN_CONTENT',
                'status' => 'IGNORED',
                'amount' => $amount > 0 ? $amount : null,
                'currency' => 'VND',
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'No invoice found']);
        }

        $order = Order::query()->where('invoice_number', $invoice)->first();
        if (! $order) {
            return $this->storeTransactionAndRespond(self::CHANNEL_BANK_HUB, $dedupeKey, [
                'order_id' => null,
                'payment_id' => null,
                'invoice_number' => $invoice,
                'provider_event' => 'ORDER_NOT_FOUND',
                'status' => 'IGNORED',
                'amount' => $amount > 0 ? $amount : null,
                'currency' => 'VND',
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'Order not found']);
        }

        $expectedAccountNumber = (string) config('sepay.qr_account_number', '');
        if ($expectedAccountNumber !== '' && $accountNumber !== '' && $accountNumber !== $expectedAccountNumber) {
            $payment = Payment::create([
                'order_id' => $order->getKey(),
                'provider' => 'sepay',
                'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
                'provider_event' => 'TRANSFER_IN_WRONG_ACCOUNT',
                'status' => 'IGNORED',
                'currency' => $order->currency,
                'amount' => $amount > 0 ? $amount : $order->amount,
                'raw_payload' => $data,
                'paid_at' => null,
            ]);

            return $this->storeTransactionAndRespond(self::CHANNEL_BANK_HUB, $dedupeKey, [
                'order_id' => $order->getKey(),
                'payment_id' => $payment->getKey(),
                'invoice_number' => $invoice,
                'provider_event' => 'TRANSFER_IN_WRONG_ACCOUNT',
                'status' => 'IGNORED',
                'amount' => $payment->amount,
                'currency' => $order->currency,
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'Wrong receiving account']);
        }

        if ($providerPaymentId !== '' && Payment::query()
            ->where('provider', 'sepay')
            ->where('provider_payment_id', $providerPaymentId)
            ->exists()) {
            return response()->json(['success' => true], 200);
        }

        $expectedAmount = (int) round((float) $order->amount);
        if ($amount > 0 && $expectedAmount > 0 && $amount !== $expectedAmount) {
            $payment = Payment::create([
                'order_id' => $order->getKey(),
                'provider' => 'sepay',
                'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
                'provider_event' => 'TRANSFER_IN_MISMATCH_AMOUNT',
                'status' => 'IGNORED',
                'currency' => $order->currency,
                'amount' => $amount,
                'raw_payload' => $data,
                'paid_at' => null,
            ]);

            return $this->storeTransactionAndRespond(self::CHANNEL_BANK_HUB, $dedupeKey, [
                'order_id' => $order->getKey(),
                'payment_id' => $payment->getKey(),
                'invoice_number' => $invoice,
                'provider_event' => 'TRANSFER_IN_MISMATCH_AMOUNT',
                'status' => 'IGNORED',
                'amount' => $amount,
                'currency' => $order->currency,
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'Amount mismatch']);
        }

        if ($order->status !== 'PAID') {
            $this->markOrderAsPaid($order);
        }

        $payment = Payment::create([
            'order_id' => $order->getKey(),
            'provider' => 'sepay',
            'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
            'provider_event' => 'TRANSFER_IN',
            'status' => 'SUCCEEDED',
            'currency' => $order->currency,
            'amount' => $amount > 0 ? $amount : $order->amount,
            'raw_payload' => $data,
            'paid_at' => now(),
        ]);

        return $this->storeTransactionAndRespond(self::CHANNEL_BANK_HUB, $dedupeKey, [
            'order_id' => $order->getKey(),
            'payment_id' => $payment->getKey(),
            'invoice_number' => $invoice,
            'provider_event' => 'TRANSFER_IN',
            'status' => 'SUCCEEDED',
            'amount' => $payment->amount,
            'currency' => $order->currency,
            'raw_payload' => $data,
        ], ['success' => true]);
    }

    /**
     * SePay Payment Gateway IPN (JSON), e.g. notification_type ORDER_PAID.
     */
    public function ipn(Request $request): JsonResponse
    {
        $unauthorized = $this->sepay->webhookUnauthorizedResponse($request);
        if ($unauthorized !== null) {
            return $unauthorized;
        }

        $data = $request->json()->all();
        $notificationType = (string) Arr::get($data, 'notification_type', '');

        if ($notificationType !== 'ORDER_PAID') {
            return response()->json(['success' => true], 200);
        }

        $dedupeKey = $this->pgIpnDedupeKey($data);
        $replay = $this->respondIfTransactionReplay(self::CHANNEL_PG_IPN, $dedupeKey);
        if ($replay !== null) {
            return $replay;
        }

        $invoice = (string) Arr::get($data, 'order.order_invoice_number', '');
        if ($invoice === '') {
            return $this->storeTransactionAndRespond(self::CHANNEL_PG_IPN, $dedupeKey, [
                'order_id' => null,
                'payment_id' => null,
                'invoice_number' => null,
                'provider_event' => 'PG_NO_INVOICE',
                'status' => 'IGNORED',
                'amount' => null,
                'currency' => 'VND',
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'No invoice']);
        }

        $order = Order::query()->where('invoice_number', $invoice)->first();
        if (! $order) {
            return $this->storeTransactionAndRespond(self::CHANNEL_PG_IPN, $dedupeKey, [
                'order_id' => null,
                'payment_id' => null,
                'invoice_number' => $invoice,
                'provider_event' => 'PG_ORDER_NOT_FOUND',
                'status' => 'IGNORED',
                'amount' => null,
                'currency' => 'VND',
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'Order not found']);
        }

        $providerPaymentId = (string) Arr::get($data, 'transaction.id', '');
        if ($providerPaymentId !== '' && Payment::query()
            ->where('provider', 'sepay')
            ->where('provider_payment_id', $providerPaymentId)
            ->exists()) {
            return response()->json(['success' => true], 200);
        }

        $txnAmountRaw = Arr::get($data, 'transaction.transaction_amount', Arr::get($data, 'order.order_amount'));
        $txnAmount = is_numeric($txnAmountRaw) ? (int) round((float) $txnAmountRaw) : 0;
        $expectedAmount = (int) round((float) $order->amount);
        if ($txnAmount > 0 && $expectedAmount > 0 && $txnAmount !== $expectedAmount) {
            $payment = Payment::create([
                'order_id' => $order->getKey(),
                'provider' => 'sepay',
                'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
                'provider_event' => 'PG_ORDER_PAID_MISMATCH_AMOUNT',
                'status' => 'IGNORED',
                'currency' => $order->currency,
                'amount' => $txnAmount,
                'raw_payload' => $data,
                'paid_at' => null,
            ]);

            return $this->storeTransactionAndRespond(self::CHANNEL_PG_IPN, $dedupeKey, [
                'order_id' => $order->getKey(),
                'payment_id' => $payment->getKey(),
                'invoice_number' => $invoice,
                'provider_event' => 'PG_ORDER_PAID_MISMATCH_AMOUNT',
                'status' => 'IGNORED',
                'amount' => $txnAmount,
                'currency' => $order->currency,
                'raw_payload' => $data,
            ], ['success' => true, 'message' => 'Amount mismatch']);
        }

        if ($order->status !== 'PAID') {
            $this->markOrderAsPaid($order);
        }

        $payment = Payment::create([
            'order_id' => $order->getKey(),
            'provider' => 'sepay',
            'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
            'provider_event' => 'PG_ORDER_PAID',
            'status' => 'SUCCEEDED',
            'currency' => $order->currency,
            'amount' => $txnAmount > 0 ? $txnAmount : $order->amount,
            'raw_payload' => $data,
            'paid_at' => now(),
        ]);

        return $this->storeTransactionAndRespond(self::CHANNEL_PG_IPN, $dedupeKey, [
            'order_id' => $order->getKey(),
            'payment_id' => $payment->getKey(),
            'invoice_number' => $invoice,
            'provider_event' => 'PG_ORDER_PAID',
            'status' => 'SUCCEEDED',
            'amount' => $payment->amount,
            'currency' => $order->currency,
            'raw_payload' => $data,
        ], ['success' => true]);
    }

    private function bankHubDedupeKey(array $data): string
    {
        $id = (string) ($this->sepay->extractTransactionId($data) ?? '');
        if ($id !== '') {
            return $id;
        }

        return $this->sepay->buildTransactionKey($data);
    }

    private function pgIpnDedupeKey(array $data): string
    {
        $id = (string) Arr::get($data, 'transaction.id', '');
        if ($id !== '') {
            return $id;
        }

        return $this->sepay->buildTransactionKey($data);
    }

    private function respondIfTransactionReplay(string $channel, string $dedupeKey): ?JsonResponse
    {
        if (PaymentTransaction::query()->where('channel', $channel)->where('dedupe_key', $dedupeKey)->exists()) {
            return response()->json(['success' => true], 200);
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $json
     */
    private function storeTransactionAndRespond(string $channel, string $dedupeKey, array $payload, array $json): JsonResponse
    {
        $attrs = array_merge($payload, [
            'channel' => $channel,
            'dedupe_key' => $dedupeKey,
        ]);

        try {
            PaymentTransaction::query()->create($attrs);
        } catch (QueryException $e) {
            if ($this->isUniqueConstraintViolation($e)) {
                return response()->json(['success' => true], 200);
            }
            throw $e;
        }

        return response()->json($json, 200);
    }

    private function isUniqueConstraintViolation(QueryException $e): bool
    {
        $sqlState = (string) ($e->errorInfo[0] ?? '');
        if ($sqlState === '23505') {
            return true;
        }

        $code = (int) ($e->errorInfo[1] ?? 0);

        return in_array($code, [1062, 19], true);
    }

    private function markOrderAsPaid(Order $order): void
    {
        $order->status = 'PAID';
        $order->paid_at = now();
        $this->packageExpiry->applyPlanExpiryOnPaid($order);
        $order->save();
    }
}
