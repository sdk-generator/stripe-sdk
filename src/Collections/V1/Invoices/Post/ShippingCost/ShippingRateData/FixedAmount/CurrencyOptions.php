<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\Post\ShippingCost\ShippingRateData\FixedAmount;

use \StripeSDK\DTOs\V1\Invoices\Post\ShippingCost\ShippingRateData\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
