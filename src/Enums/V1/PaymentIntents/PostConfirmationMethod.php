<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents;

enum PostConfirmationMethod: string
{
    case Automatic = 'automatic';
    case Manual = 'manual';
}
