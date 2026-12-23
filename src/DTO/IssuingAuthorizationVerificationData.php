<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AddressLine1Check2;

final class IssuingAuthorizationVerificationData extends DTO
{
    #[Required]
    public AddressLine1Check2 $address_line1_check;

    #[Required]
    public AddressLine1Check2 $address_postal_code_check;

    public ?IssuingAuthorizationAuthenticationExemption $authentication_exemption;

    #[Required]
    public AddressLine1Check2 $cvc_check;

    #[Required]
    public AddressLine1Check2 $expiry_check;

    #[Length(max: 5000), NullableField]
    public ?string $postal_code;

    public ?IssuingAuthorizationThreeDSecure $three_d_secure;
}
