<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingBillResourceInvoicingTaxesTax;
use \TypedArray\TypedCollection;

final class CreditNoteTotalTaxes extends TypedCollection
{
    protected BillingBillResourceInvoicingTaxesTax $type;
}
