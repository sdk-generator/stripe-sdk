<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;

/**
 * invoice_payment_method_options_param
 */
final class BankAccountDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\FinancialConnectionsDTO $financial_connections;
    public \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
