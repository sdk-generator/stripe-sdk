<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class PostPromotionCodesBodyPromotion extends DTO
{
    #[Length(max: 5000)]
    public string $coupon;

    #[Wire('type')]
    public const string TYPE = 'coupon';
}
