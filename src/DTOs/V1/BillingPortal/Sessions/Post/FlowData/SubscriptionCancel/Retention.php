<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionCancel;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionCancel\Retention\CouponOffer;

final class Retention extends DTO
{
    #[Required]
    public CouponOffer $coupon_offer;

    #[Wire('type')]
    public const string TYPE = 'coupon_offer';
}
