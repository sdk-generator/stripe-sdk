<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\{AuthenticationExemption, ThreeDSecure};
use \StripeSDK\Enums\{
    IssuingAuthorizationVerificationDataAddressLine1Check, IssuingAuthorizationVerificationDataAddressPostalCodeCheck,
    IssuingAuthorizationVerificationDataCvcCheck, IssuingAuthorizationVerificationDataExpiryCheck
};

final class VerificationData extends DTO
{
    public IssuingAuthorizationVerificationDataAddressLine1Check $address_line1_check;

    public IssuingAuthorizationVerificationDataAddressPostalCodeCheck $address_postal_code_check;

    public AuthenticationExemption $authentication_exemption;

    public IssuingAuthorizationVerificationDataCvcCheck $cvc_check;

    public IssuingAuthorizationVerificationDataExpiryCheck $expiry_check;

    public ThreeDSecure $three_d_secure;
}
