<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

/**
 * payment_intent_payment_method_options_param
 */
final class BankAccountDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'target_date' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsDTO $financial_connections;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\MandateOptionsDTO $mandate_options;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\AccountNetworksDTO $networks;
    public \StripeSDK\Enums\SetupFutureUsage\OptionsUpiEnum $setup_future_usage;
    public string $target_date {
        set {
            $this->assigning('target_date', $value);
            $this->target_date = $value;
        }
    }
    public \StripeSDK\Enums\TransactionPurpose\IntentsPaymentMethodOptionsUsBankAccountEnum $transaction_purpose;
    public \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\OptionsUpiEnum::from($value) : parent::assignMember($name, $value),
            'target_date' => is_string($value) ? $this->target_date = $value : parent::assignMember($name, $value),
            'transaction_purpose' => is_string($value) ? $this->transaction_purpose = \StripeSDK\Enums\TransactionPurpose\IntentsPaymentMethodOptionsUsBankAccountEnum::from($value) : parent::assignMember($name, $value),
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\VerificationMethod\DebitPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
