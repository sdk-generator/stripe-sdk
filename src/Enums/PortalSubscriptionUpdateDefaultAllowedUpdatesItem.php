<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PortalSubscriptionUpdateDefaultAllowedUpdatesItem: string
{
    case Price = 'price';
    case PromotionCode = 'promotion_code';
    case Quantity = 'quantity';
}
