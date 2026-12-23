<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\Post\ShippingCost\ShippingRateData\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostInvoicesBodyShippingCostShippingRateDataFixedAmountCurrencyOptions extends TypedMap
{
    protected Item $type;
}
