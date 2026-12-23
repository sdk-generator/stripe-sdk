<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\LineItem;
use \TypedArray\TypedCollection;

final class GetInvoicesInvoiceLinesResponse200Data extends TypedCollection
{
    protected LineItem $type;
}
