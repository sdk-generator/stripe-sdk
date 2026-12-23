<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode;

enum FlexibleProrationDiscounts: string
{
    case Included = 'included';
    case Itemized = 'itemized';
}
