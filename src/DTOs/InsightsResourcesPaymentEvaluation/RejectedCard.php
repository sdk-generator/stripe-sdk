<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\InsightsResourcesPaymentEvaluation;

/**
 * Rejected Card
 *
 * Details of an rejected card outcome attached to this payment evaluation.
 */
final class RejectedCard extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'address_line1_check',
        'address_postal_code_check',
        'cvc_check',
        'reason',
    ];

    /**
     * Result of the address line 1 check.
     */
    public \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum $address_line1_check;
    /**
     * Indicates whether the cardholder provided a postal code and if it matched the cardholder’s billing address.
     */
    public \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum $address_postal_code_check;
    /**
     * Result of the CVC check.
     */
    public \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum $cvc_check;
    /**
     * Card issuer's reason for the network decline.
     */
    public \StripeSDK\Enums\Reason\RejectedCardEnum $reason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address_line1_check' => is_string($value) ? $this->address_line1_check = \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            'address_postal_code_check' => is_string($value) ? $this->address_postal_code_check = \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            'cvc_check' => is_string($value) ? $this->cvc_check = \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            'reason' => is_string($value) ? $this->reason = \StripeSDK\Enums\Reason\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
