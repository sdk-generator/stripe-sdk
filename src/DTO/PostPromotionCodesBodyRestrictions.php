<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPromotionCodesBodyRestrictionsCurrencyOptions;

final class PostPromotionCodesBodyRestrictions extends DTO
{
    public PostPromotionCodesBodyRestrictionsCurrencyOptions $currency_options;

    public bool $first_time_transaction;

    public int $minimum_amount;

    public string $minimum_amount_currency;
}
