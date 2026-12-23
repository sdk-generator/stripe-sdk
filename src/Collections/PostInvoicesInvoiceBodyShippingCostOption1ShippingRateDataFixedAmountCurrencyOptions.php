<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataFixedAmountCurrencyOptions extends TypedMap
{
    protected Item $type;
}
