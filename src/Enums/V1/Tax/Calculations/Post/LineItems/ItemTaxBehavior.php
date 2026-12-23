<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Tax\Calculations\Post\LineItems;

enum ItemTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
