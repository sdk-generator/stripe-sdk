<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesCreatePreviewBodyInvoiceItemsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyInvoiceItems extends TypedCollection
{
    protected PostInvoicesCreatePreviewBodyInvoiceItemsItem $type;
}
