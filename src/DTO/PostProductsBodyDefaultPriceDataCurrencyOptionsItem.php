<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostProductsBodyDefaultPriceDataCurrencyOptionsItemTiers;
use \StripeSDK\Enums\TaxBehavior2;

final class PostProductsBodyDefaultPriceDataCurrencyOptionsItem extends DTO
{
    public PostProductsBodyDefaultPriceDataCurrencyOptionsItemCustomUnitAmount $custom_unit_amount;

    public TaxBehavior2 $tax_behavior;

    public PostProductsBodyDefaultPriceDataCurrencyOptionsItemTiers $tiers;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
