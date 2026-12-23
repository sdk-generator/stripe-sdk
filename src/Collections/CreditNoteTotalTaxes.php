<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BillingBillResourceInvoicingTaxesTax;
use \TypedArray\TypedCollection;

final class CreditNoteTotalTaxes extends TypedCollection
{
    protected BillingBillResourceInvoicingTaxesTax $type;
}
