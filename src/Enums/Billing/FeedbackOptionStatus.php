<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Billing;

enum FeedbackOptionStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
