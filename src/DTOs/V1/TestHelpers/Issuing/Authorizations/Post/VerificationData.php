<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData\{AuthenticationExemption, ThreeDSecure};
use \StripeSDK\Enums\{AddressLine1Check2, AddressPostalCodeCheck2, CvcCheck2, ExpiryCheck};

final class VerificationData extends DTO
{
    public AddressLine1Check2 $address_line1_check;

    public AddressPostalCodeCheck2 $address_postal_code_check;

    public AuthenticationExemption $authentication_exemption;

    public CvcCheck2 $cvc_check;

    public ExpiryCheck $expiry_check;

    public ThreeDSecure $three_d_secure;
}
