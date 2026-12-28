<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item\Tiers;
use \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item\CustomUnitAmount;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Item extends DTO
{
    public CustomUnitAmount $custom_unit_amount;

    public CurrencyOptionTaxBehavior $tax_behavior;

    public Tiers $tiers;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
