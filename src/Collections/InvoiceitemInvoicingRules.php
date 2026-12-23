<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoicingRule;
use \TypedArray\TypedCollection;

final class InvoiceitemInvoicingRules extends TypedCollection
{
    protected InvoicingRule $type;
}
