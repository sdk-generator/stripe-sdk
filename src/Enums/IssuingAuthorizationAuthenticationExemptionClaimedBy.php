<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingAuthorizationAuthenticationExemptionClaimedBy: string
{
    case Acquirer = 'acquirer';
    case Issuer = 'issuer';
}
