<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\ByCoupon\Post\CurrencyOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $amount_off;
}
