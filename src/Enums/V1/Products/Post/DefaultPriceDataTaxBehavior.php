<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Products\Post;

enum DefaultPriceDataTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
