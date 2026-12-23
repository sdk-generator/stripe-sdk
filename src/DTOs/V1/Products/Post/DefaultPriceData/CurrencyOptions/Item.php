<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostProductsBodyDefaultPriceDataCurrencyOptionsItemTiers;
use \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item\CustomUnitAmount;
use \StripeSDK\Enums\V1\Products\Post\DefaultPriceData\CurrencyOptions\ItemTaxBehavior;

final class Item extends DTO
{
    public CustomUnitAmount $custom_unit_amount;

    public ItemTaxBehavior $tax_behavior;

    public PostProductsBodyDefaultPriceDataCurrencyOptionsItemTiers $tiers;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
