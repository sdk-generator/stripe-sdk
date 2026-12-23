<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\InvoicesResourceInvoiceTaxId;
use \TypedArray\TypedCollection;

final class InvoiceCustomerTaxIds extends TypedCollection
{
    protected InvoicesResourceInvoiceTaxId $type;
}
