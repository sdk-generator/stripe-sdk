<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

enum AuthenticationExemptionClaimedBy: string
{
    case Acquirer = 'acquirer';
    case Issuer = 'issuer';
}
