<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PromotionCodesResourcePromotion extends DTO
{
    public string|Coupon|null $coupon;

    #[Wire('type')]
    public const string TYPE = 'coupon';
}
