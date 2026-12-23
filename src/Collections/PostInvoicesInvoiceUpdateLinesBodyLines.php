<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesInvoiceUpdateLinesBodyLinesItem;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceUpdateLinesBodyLines extends TypedCollection
{
    protected PostInvoicesInvoiceUpdateLinesBodyLinesItem $type;
}
