<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Tax\Calculations\Post;

enum ShippingCostTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
