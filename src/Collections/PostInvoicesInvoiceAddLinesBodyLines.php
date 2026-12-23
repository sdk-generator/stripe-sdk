<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesInvoiceAddLinesBodyLinesItem;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceAddLinesBodyLines extends TypedCollection
{
    protected PostInvoicesInvoiceAddLinesBodyLinesItem $type;
}
