<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Invoice;
use \TypedArray\TypedCollection;

final class GetInvoicesSearchResponse200Data extends TypedCollection
{
    protected Invoice $type;
}
