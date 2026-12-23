<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Post\Items\Item;

enum PriceDataTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
