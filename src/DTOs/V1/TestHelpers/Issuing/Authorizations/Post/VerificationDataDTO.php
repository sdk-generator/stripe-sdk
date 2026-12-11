<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

/**
 * verification_data_specs
 *
 * Verifications that Stripe performed on information that the cardholder provided to the merchant.
 */
final class VerificationDataDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum $address_line1_check;
    public \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum $address_postal_code_check;
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\AuthenticationExemptionDTO $authentication_exemption;
    public \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum $cvc_check;
    public \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum $expiry_check;
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\DSecureDTO $three_d_secure;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address_line1_check' => is_string($value) ? $this->address_line1_check = \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum::from($value) : parent::assignMember($name, $value),
            'address_postal_code_check' => is_string($value) ? $this->address_postal_code_check = \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum::from($value) : parent::assignMember($name, $value),
            'cvc_check' => is_string($value) ? $this->cvc_check = \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum::from($value) : parent::assignMember($name, $value),
            'expiry_check' => is_string($value) ? $this->expiry_check = \StripeSDK\Enums\AddressLine1Check\VerificationDataEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
