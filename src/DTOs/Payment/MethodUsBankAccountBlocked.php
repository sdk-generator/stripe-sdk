<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment;

/**
 * payment_method_us_bank_account_blocked
 */
final class MethodUsBankAccountBlocked extends \SDKGenerator\Runtime\DTO
{
    /**
     * The ACH network code that resulted in this block.
     */
    public ?\StripeSDK\Enums\NetworkCodeEnum $network_code;
    /**
     * The reason why this PaymentMethod's fingerprint has been blocked
     */
    public ?\StripeSDK\Enums\Reason\AccountBlockedEnum $reason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'network_code' => $value === null || is_string($value) ? $this->network_code = $value === null ? null : \StripeSDK\Enums\NetworkCodeEnum::from($value) : parent::assignMember($name, $value),
            'reason' => $value === null || is_string($value) ? $this->reason = $value === null ? null : \StripeSDK\Enums\Reason\AccountBlockedEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
