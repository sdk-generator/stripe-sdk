<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionCancel\Retention;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CouponOffer extends DTO
{
    #[Required, Length(max: 5000)]
    public string $coupon;
}
