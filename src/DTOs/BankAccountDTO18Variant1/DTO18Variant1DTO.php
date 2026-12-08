<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BankAccountDTO18Variant1;

/**
 * payment_intent_payment_method_options_param
 */
final class DTO18Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'target_date' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\BankAccountDTO18Variant1\FinancialConnectionsDTO $financial_connections;
    public \StripeSDK\DTOs\BankAccountDTO18Variant1\MandateOptionsDTO $mandate_options;
    public \StripeSDK\DTOs\BankAccountDTO18Variant1\BankAccountDTO18Variant1NetworksDTO $networks;
    public \StripeSDK\Enums\BankAccountDTO18Variant1\FutureUsageEnum $setup_future_usage;
    public string $target_date {
        set {
            $this->assigning('target_date', $value);
            $this->target_date = $value;
        }
    }
    public \StripeSDK\Enums\BankAccountDTO18Variant1\TransactionPurposeEnum $transaction_purpose;
    public \StripeSDK\Enums\BankAccountDTO18Variant1\VerificationMethodEnum $verification_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\BankAccountDTO18Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            'target_date' => is_string($value) ? $this->target_date = $value : parent::assignMember($name, $value),
            'transaction_purpose' => is_string($value) ? $this->transaction_purpose = \StripeSDK\Enums\BankAccountDTO18Variant1\TransactionPurposeEnum::from($value) : parent::assignMember($name, $value),
            'verification_method' => is_string($value) ? $this->verification_method = \StripeSDK\Enums\BankAccountDTO18Variant1\VerificationMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
