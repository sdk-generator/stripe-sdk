<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
