<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdatesItem: string
{
    case Price = 'price';
    case PromotionCode = 'promotion_code';
    case Quantity = 'quantity';
}
