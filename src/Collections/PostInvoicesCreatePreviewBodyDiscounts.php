<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesCreatePreviewBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyDiscounts extends TypedCollection
{
    protected PostInvoicesCreatePreviewBodyDiscountsItem $type;
}
