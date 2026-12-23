<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\FeedbackOptions\Get;

enum QueryStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
