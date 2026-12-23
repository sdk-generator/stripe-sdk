<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPromotionCodesBodyRestrictionsCurrencyOptions;

final class Restrictions extends DTO
{
    public PostPromotionCodesBodyRestrictionsCurrencyOptions $currency_options;

    public bool $first_time_transaction;

    public int $minimum_amount;

    public string $minimum_amount_currency;
}
