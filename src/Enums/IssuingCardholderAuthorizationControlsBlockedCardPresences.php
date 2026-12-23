<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardholderAuthorizationControlsBlockedCardPresences: string
{
    case NotPresent = 'not_present';
    case Present = 'present';
}
