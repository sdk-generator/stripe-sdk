<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscription\Migrate\Post\BillingMode;

enum FlexibleProrationDiscounts: string
{
    case Included = 'included';
    case Itemized = 'itemized';
}
