<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PromotionCodes\ByPromotionCode\Post\Restrictions\CurrencyOptions;

final class Restrictions extends DTO
{
    public CurrencyOptions $currency_options;
}
