<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions;

/**
 * invoice_payment_method_options_param
 */
final class OptionsCardDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\CardInstallmentsDTO $installments;
    public \StripeSDK\Enums\RequestThreeDSecureEnum $request_three_d_secure;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'request_three_d_secure' => is_string($value) ? $this->request_three_d_secure = \StripeSDK\Enums\RequestThreeDSecureEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
