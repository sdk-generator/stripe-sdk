<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AddressLine1Check2;

final class PostTestHelpersIssuingAuthorizationsBodyVerificationData extends DTO
{
    public AddressLine1Check2 $address_line1_check;

    public AddressLine1Check2 $address_postal_code_check;

    public PostTestHelpersIssuingAuthorizationsBodyVerificationDataAuthenticationExemption $authentication_exemption;

    public AddressLine1Check2 $cvc_check;

    public AddressLine1Check2 $expiry_check;

    public PostTestHelpersIssuingAuthorizationsBodyVerificationDataThreeDSecure $three_d_secure;
}
