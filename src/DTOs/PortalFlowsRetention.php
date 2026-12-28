<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PortalFlowsRetention extends DTO
{
    public ?PortalFlowsCouponOffer $coupon_offer;

    #[Wire('type')]
    public const string TYPE = 'coupon_offer';
}
