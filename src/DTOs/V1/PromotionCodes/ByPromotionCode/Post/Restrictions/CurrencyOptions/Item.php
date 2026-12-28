<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post\Restrictions\CurrencyOptions;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $minimum_amount;
}
