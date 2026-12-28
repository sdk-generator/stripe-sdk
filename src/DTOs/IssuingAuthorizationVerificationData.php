<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    IssuingAuthorizationVerificationDataAddressLine1Check, IssuingAuthorizationVerificationDataAddressPostalCodeCheck,
    IssuingAuthorizationVerificationDataCvcCheck, IssuingAuthorizationVerificationDataExpiryCheck
};

final class IssuingAuthorizationVerificationData extends DTO
{
    #[Required]
    public IssuingAuthorizationVerificationDataAddressLine1Check $address_line1_check;

    #[Required]
    public IssuingAuthorizationVerificationDataAddressPostalCodeCheck $address_postal_code_check;

    public ?IssuingAuthorizationAuthenticationExemption $authentication_exemption;

    #[Required]
    public IssuingAuthorizationVerificationDataCvcCheck $cvc_check;

    #[Required]
    public IssuingAuthorizationVerificationDataExpiryCheck $expiry_check;

    #[Length(max: 5000), NullableField]
    public ?string $postal_code;

    public ?IssuingAuthorizationThreeDSecure $three_d_secure;
}
