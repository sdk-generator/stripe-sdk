<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post;

/**
 * update_param
 *
 * If this is an `us_bank_account` PaymentMethod, this hash contains details about the US bank account payment method.
 */
final class BankAccountDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\AccountHolderType\BankAccountEnum $account_holder_type;
    public \StripeSDK\Enums\AccountType\BankAccountEnum $account_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'account_holder_type' => is_string($value) ? $this->account_holder_type = \StripeSDK\Enums\AccountHolderType\BankAccountEnum::from($value) : parent::assignMember($name, $value),
            'account_type' => is_string($value) ? $this->account_type = \StripeSDK\Enums\AccountType\BankAccountEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
