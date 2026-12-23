<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PostBillingPortalSessionsBodyFlowDataSubscriptionCancelRetention extends DTO
{
    #[Required]
    public PostBillingPortalSessionsBodyFlowDataSubscriptionCancelRetentionCouponOffer $coupon_offer;

    #[Wire('type')]
    public const string TYPE = 'coupon_offer';
}
