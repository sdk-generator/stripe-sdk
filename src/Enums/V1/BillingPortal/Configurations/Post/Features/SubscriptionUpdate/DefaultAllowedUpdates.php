<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate;

enum DefaultAllowedUpdates: string
{
    case Price = 'price';
    case PromotionCode = 'promotion_code';
    case Quantity = 'quantity';
}
