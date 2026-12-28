<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class AppliesTo extends DTO
{
    public StringMap $products;
}
