<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesInvoiceRemoveLinesBodyLinesItem;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceRemoveLinesBodyLines extends TypedCollection
{
    protected PostInvoicesInvoiceRemoveLinesBodyLinesItem $type;
}
