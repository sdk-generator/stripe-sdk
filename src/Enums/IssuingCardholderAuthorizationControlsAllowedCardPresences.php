<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardholderAuthorizationControlsAllowedCardPresences: string
{
    case NotPresent = 'not_present';
    case Present = 'present';
}
