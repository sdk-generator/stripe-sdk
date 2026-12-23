<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPricesBodyCurrencyOptionsItemTiers;
use \StripeSDK\Enums\TaxBehavior2;

final class PostPricesBodyCurrencyOptionsItem extends DTO
{
    public PostPricesBodyCurrencyOptionsItemCustomUnitAmount $custom_unit_amount;

    public TaxBehavior2 $tax_behavior;

    public PostPricesBodyCurrencyOptionsItemTiers $tiers;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
