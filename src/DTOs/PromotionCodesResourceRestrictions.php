<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PromotionCodesResourceRestrictions\CurrencyOptions;

final class PromotionCodesResourceRestrictions extends DTO
{
    public CurrencyOptions $currency_options;

    #[Required]
    public bool $first_time_transaction;

    public ?int $minimum_amount;

    #[Length(max: 5000), NullableField]
    public ?string $minimum_amount_currency;
}
