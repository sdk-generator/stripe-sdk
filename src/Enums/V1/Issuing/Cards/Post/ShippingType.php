<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cards\Post;

enum ShippingType: string
{
    case Bulk = 'bulk';
    case Individual = 'individual';
}
