<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

/**
 * IssuingCardholderRequirements
 */
final class CardholderRequirements extends \SDKGenerator\Runtime\DTO
{
    /**
     * If `disabled_reason` is present, all cards will decline authorizations with `cardholder_verification_required` reason.
     */
    public ?\StripeSDK\Enums\DisabledReason\CardholderRequirementsEnum $disabled_reason;
    /**
     * Array of fields that need to be collected in order to verify and re-enable the cardholder.
     */
    public ?\StripeSDK\Collections\PastDueEnumArray $past_due;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'disabled_reason' => $value === null || is_string($value) ? $this->disabled_reason = $value === null ? null : \StripeSDK\Enums\DisabledReason\CardholderRequirementsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
