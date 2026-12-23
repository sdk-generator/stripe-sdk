<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPromotionCodesPromotionCodeBodyRestrictionsCurrencyOptions;

final class PostPromotionCodesPromotionCodeBodyRestrictions extends DTO
{
    public PostPromotionCodesPromotionCodeBodyRestrictionsCurrencyOptions $currency_options;
}
