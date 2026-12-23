<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Post\CurrencyOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPricesBodyCurrencyOptionsItemTiers;
use \StripeSDK\DTOs\V1\Prices\Post\CurrencyOptions\Item\CustomUnitAmount;
use \StripeSDK\Enums\TaxBehavior2;

final class Item extends DTO
{
    public CustomUnitAmount $custom_unit_amount;

    public TaxBehavior2 $tax_behavior;

    public PostPricesBodyCurrencyOptionsItemTiers $tiers;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
