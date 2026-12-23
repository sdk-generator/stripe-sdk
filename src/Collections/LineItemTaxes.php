<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingBillResourceInvoicingTaxesTax;
use \TypedArray\TypedCollection;

final class LineItemTaxes extends TypedCollection
{
    protected BillingBillResourceInvoicingTaxesTax $type;
}
