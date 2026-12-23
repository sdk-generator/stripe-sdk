<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPromotionCodesPromotionCodeBodyRestrictionsCurrencyOptions;

final class Restrictions extends DTO
{
    public PostPromotionCodesPromotionCodeBodyRestrictionsCurrencyOptions $currency_options;
}
