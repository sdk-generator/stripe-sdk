<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CustomerBalanceDTO8Variant1;

/**
 * payment_intent_payment_method_options_param
 */
final class DTO8Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\CustomerBalanceDTO8Variant1\BankTransferDTO $bank_transfer;
    public \StripeSDK\Enums\CustomerBalanceDTO8Variant1\FundingTypeEnum $funding_type;
    public \StripeSDK\Enums\CustomerBalanceDTO8Variant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'funding_type' => is_string($value) ? $this->funding_type = \StripeSDK\Enums\CustomerBalanceDTO8Variant1\FundingTypeEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\CustomerBalanceDTO8Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
