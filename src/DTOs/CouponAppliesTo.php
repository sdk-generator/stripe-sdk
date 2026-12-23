<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class CouponAppliesTo extends DTO
{
    #[Required]
    public Strings $products;
}
