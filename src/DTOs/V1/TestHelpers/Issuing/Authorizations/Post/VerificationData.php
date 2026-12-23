<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\{AuthenticationExemption, ThreeDSecure};
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\{
    VerificationDataAddressLine1Check, VerificationDataAddressPostalCodeCheck, VerificationDataCvcCheck,
    VerificationDataExpiryCheck
};

final class VerificationData extends DTO
{
    public VerificationDataAddressLine1Check $address_line1_check;

    public VerificationDataAddressPostalCodeCheck $address_postal_code_check;

    public AuthenticationExemption $authentication_exemption;

    public VerificationDataCvcCheck $cvc_check;

    public VerificationDataExpiryCheck $expiry_check;

    public ThreeDSecure $three_d_secure;
}
