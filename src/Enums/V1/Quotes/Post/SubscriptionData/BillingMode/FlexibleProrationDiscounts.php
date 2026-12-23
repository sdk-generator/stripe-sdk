<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Quotes\Post\SubscriptionData\BillingMode;

enum FlexibleProrationDiscounts: string
{
    case Included = 'included';
    case Itemized = 'itemized';
}
