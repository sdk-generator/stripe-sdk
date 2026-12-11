<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PaymentsPrimitivesPaymentRecordsResourcePaymentMethod;

/**
 * PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceChecks
 */
final class CardDetailsResourceChecks extends \SDKGenerator\Runtime\DTO
{
    /**
     * If you provide a value for `address.line1`, the check result is one of `pass`, `fail`, `unavailable`, or `unchecked`.
     */
    public ?\StripeSDK\Enums\AddressLine1Check\RejectedCardEnum $address_line1_check;
    /**
     * If you provide a address postal code, the check result is one of `pass`, `fail`, `unavailable`, or `unchecked`.
     */
    public ?\StripeSDK\Enums\AddressLine1Check\RejectedCardEnum $address_postal_code_check;
    /**
     * If you provide a CVC, the check results is one of `pass`, `fail`, `unavailable`, or `unchecked`.
     */
    public ?\StripeSDK\Enums\AddressLine1Check\RejectedCardEnum $cvc_check;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address_line1_check' => $value === null || is_string($value) ? $this->address_line1_check = $value === null ? null : \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            'address_postal_code_check' => $value === null || is_string($value) ? $this->address_postal_code_check = $value === null ? null : \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            'cvc_check' => $value === null || is_string($value) ? $this->cvc_check = $value === null ? null : \StripeSDK\Enums\AddressLine1Check\RejectedCardEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
