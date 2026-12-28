<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Products\Post\DefaultPriceData\CurrencyOptions;
use \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\{CustomUnitAmount, Recurring};
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class DefaultPriceData extends DTO
{
    #[Required]
    public string $currency;

    public CurrencyOptions $currency_options;

    public CustomUnitAmount $custom_unit_amount;

    public StringMap $metadata;

    public Recurring $recurring;

    public CurrencyOptionTaxBehavior $tax_behavior;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
