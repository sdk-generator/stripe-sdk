<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BillingBillResourceInvoicingTaxesTax;
use \TypedArray\TypedCollection;

final class InvoiceTotalTaxes extends TypedCollection
{
    protected BillingBillResourceInvoicingTaxesTax $type;
}
