<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AuthorizationCardPresence: string
{
    case NotPresent = 'not_present';
    case Present = 'present';
}
