<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Invoiceitem;
use \TypedArray\TypedCollection;

final class GetInvoiceitemsResponse200Data extends TypedCollection
{
    protected Invoiceitem $type;
}
