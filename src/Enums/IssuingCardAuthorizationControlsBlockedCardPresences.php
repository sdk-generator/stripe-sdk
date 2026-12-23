<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardAuthorizationControlsBlockedCardPresences: string
{
    case NotPresent = 'not_present';
    case Present = 'present';
}
