<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\PersonalizationDesigns\Get;

enum QueryStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Rejected = 'rejected';
    case Review = 'review';
}
