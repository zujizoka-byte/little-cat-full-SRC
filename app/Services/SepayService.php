<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SePay\Builders\CheckoutBuilder;
use SePay\SePayClient;

/**
 * SePay: static QR image URL, Payment Gateway checkout, webhook auth, bank-hub payload parsing.
 * Uses config('sepay.*') — see config/sepay.php.
 */
class SepayService
{
    /**
     * Payment Gateway: SePay checkout POST URL + hidden form fields.
     * Returns null when PG checkout is disabled or merchant credentials are missing.
     *
     * @return array{action_url: string, fields: array<string, mixed>}|null
     *
     * @throws \SePay\Exceptions\ValidationException
     */
    public function buildPaymentGatewayCheckout(
        string $invoiceNumber,
        int $amountVnd,
        string $description,
        string $customerId,
        string $nextReturnUrl,
        ?string $returnToUrl = null,
    ): ?array {
        $usePg = (bool) config('sepay.use_payment_gateway', false);
        $merchantId = (string) config('sepay.merchant_id', '');
        $secretKey = (string) config('sepay.secret_key', '');

        if (! $usePg || $merchantId === '' || $secretKey === '') {
            return null;
        }

        $env = config('sepay.mode') === 'production'
            ? SePayClient::ENVIRONMENT_PRODUCTION
            : SePayClient::ENVIRONMENT_SANDBOX;

        $client = new SePayClient($merchantId, $secretKey, $env);

        $q = ['next' => $nextReturnUrl];
        if (is_string($returnToUrl) && $returnToUrl !== '') {
            $q['return_to'] = $returnToUrl;
        }

        $successUrl = route('payments.success').'?'.http_build_query($q);
        $errorUrl = route('payments.error').'?'.http_build_query($q);
        $cancelUrl = route('payments.cancel').'?'.http_build_query($q);

        $paymentMethod = (string) config('sepay.checkout_payment_method', 'BANK_TRANSFER');

        $checkoutData = CheckoutBuilder::make()
            ->currency('VND')
            ->orderInvoiceNumber($invoiceNumber)
            ->orderAmount($amountVnd)
            ->operation('PURCHASE')
            ->paymentMethod($paymentMethod)
            ->orderDescription(Str::limit($description, 200))
            ->customerId($customerId)
            ->successUrl($successUrl)
            ->errorUrl($errorUrl)
            ->cancelUrl($cancelUrl)
            ->build();

        $fields = $client->checkout()->generateFormFields($checkoutData);
        $envLabel = config('sepay.mode') === 'production' ? 'production' : 'sandbox';
        $actionUrl = $client->checkout()->getCheckoutUrl($envLabel);

        return [
            'action_url' => $actionUrl,
            'fields' => $fields,
        ];
    }

    /** SePay-hosted QR image: https://qr.sepay.vn/img */
    public function buildQrUrl(string $invoiceOrOrderCode, float $amount): string
    {
        $params = http_build_query([
            'acc' => config('sepay.qr_account_number'),
            'bank' => config('sepay.qr_bank_code'),
            'amount' => (int) round($amount),
            'des' => $invoiceOrOrderCode,
        ]);

        return 'https://qr.sepay.vn/img?'.$params;
    }

    /** null = authorized; JsonResponse = 401 body for API webhooks. */
    public function webhookUnauthorizedResponse(Request $request): ?JsonResponse
    {
        if ($this->isWebhookAuthorized($request)) {
            return null;
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    public function isWebhookAuthorized(Request $request): bool
    {
        $expectedApiKey = (string) config('sepay.local_api_key', '');
        $expectedSecret = (string) config('sepay.webhook_secret', '');

        if ($expectedApiKey === '' && $expectedSecret === '') {
            return true;
        }

        $authorization = (string) $request->header('Authorization', '');

        if ($expectedApiKey !== '' && preg_match('/^Apikey\s+(.+)$/i', $authorization, $m)) {
            if (hash_equals($expectedApiKey, trim((string) ($m[1] ?? '')))) {
                return true;
            }
        }

        if ($expectedSecret !== '') {
            $xSecret = (string) $request->header('X-Secret-Key', '');
            if ($xSecret !== '' && hash_equals($expectedSecret, $xSecret)) {
                return true;
            }

            foreach ($this->plainSecretHeaderCandidates($request) as $candidate) {
                if ($candidate !== '' && hash_equals($expectedSecret, $candidate)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function buildTransactionKey(array $payload): string
    {
        $transactionId = $this->extractTransactionId($payload);

        if ($transactionId) {
            return 'tx:'.$transactionId;
        }

        return 'hash:'.sha1(json_encode([
            'reference' => $this->extractReferenceNumber($payload),
            'code' => $this->extractOrderCode($payload),
            'amount_in' => $this->extractAmountIn($payload),
            'content' => $this->extractTransactionContent($payload),
            'transaction_date' => $this->extractTransactionDate($payload),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public function extractTransactionId(array $payload): ?string
    {
        $value = $this->firstValue($payload, [
            'sepay_transaction_id',
            'transaction_id',
            'transactionId',
            'gateway_id',
            'gatewayId',
            'id',
            'data.sepay_transaction_id',
            'data.transaction_id',
            'data.transactionId',
            'data.gateway_id',
            'data.gatewayId',
            'data.id',
        ]);

        return $value !== null ? (string) $value : null;
    }

    public function extractReferenceNumber(array $payload): ?string
    {
        $value = $this->firstValue($payload, [
            'reference_number',
            'referenceNumber',
            'reference_no',
            'referenceNo',
            'reference',
            'referenceCode',
            'data.reference_number',
            'data.referenceNumber',
            'data.reference_no',
            'data.referenceNo',
            'data.reference',
        ]);

        return $value !== null ? (string) $value : null;
    }

    public function extractTransactionContent(array $payload): ?string
    {
        $value = $this->firstValue($payload, [
            'transaction_content',
            'transactionContent',
            'content',
            'description',
            'transfer_content',
            'transferContent',
            'data.transaction_content',
            'data.transactionContent',
            'data.content',
            'data.description',
            'data.transfer_content',
            'data.transferContent',
        ]);

        return $value !== null ? trim((string) $value) : null;
    }

    public function extractOrderCode(array $payload): ?string
    {
        $value = $this->firstValue($payload, [
            'code',
            'order_code',
            'orderCode',
            'data.code',
            'data.order_code',
            'data.orderCode',
        ]);

        if ($value !== null && trim((string) $value) !== '') {
            return trim((string) $value);
        }

        $content = $this->extractTransactionContent($payload);

        return $content !== null && $content !== '' ? $content : null;
    }

    public function extractAmountIn(array $payload): float
    {
        return $this->toFloat($this->firstValue($payload, [
            'amount_in',
            'amountIn',
            'transferAmount',
            'amount',
            'data.amount_in',
            'data.amountIn',
            'data.transferAmount',
            'data.amount',
        ]));
    }

    public function extractTransferType(array $payload): string
    {
        $raw = $this->firstValue($payload, [
            'transferType',
            'transfer_type',
            'data.transferType',
            'data.transfer_type',
        ]);

        return strtolower((string) ($raw ?? ''));
    }

    public function extractAccountNumber(array $payload): string
    {
        $v = $this->firstValue($payload, [
            'accountNumber',
            'account_number',
            'data.accountNumber',
            'data.account_number',
        ]);

        return $v !== null ? (string) $v : '';
    }

    /**
     * @return array<int, string>
     */
    private function plainSecretHeaderCandidates(Request $request): array
    {
        $raw = array_filter([
            $request->bearerToken() ? (string) $request->bearerToken() : null,
            (string) $request->header('X-Sepay-Webhook-Secret', ''),
            (string) $request->header('X-Sepay-Secret', ''),
            (string) $request->header('X-Webhook-Secret', ''),
        ]);

        $auth = (string) $request->header('Authorization', '');
        if ($auth !== '' && ! preg_match('/^Apikey\s+/i', $auth)) {
            $raw[] = $auth;
            if (str_starts_with($auth, 'Bearer ')) {
                $raw[] = substr($auth, 7);
            }
        }

        return array_values(array_unique(array_map('trim', $raw)));
    }

    private function firstValue(array $payload, array $paths): mixed
    {
        foreach ($paths as $path) {
            $value = data_get($payload, $path);

            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    private function toFloat(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_string($value)) {
            $value = str_replace([',', ' '], '', $value);
        }

        return (float) $value;
    }

    private function extractTransactionDate(array $payload): ?string
    {
        $value = $this->firstValue($payload, [
            'transaction_date',
            'transactionDate',
            'created_at',
            'createdAt',
            'data.transaction_date',
            'data.transactionDate',
            'data.created_at',
            'data.createdAt',
        ]);

        return $value !== null ? (string) $value : null;
    }
}
