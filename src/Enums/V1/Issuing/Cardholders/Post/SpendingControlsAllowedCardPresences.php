<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cardholders\Post;

enum SpendingControlsAllowedCardPresences: string
{
    case NotPresent = 'not_present';
    case Present = 'present';
}
