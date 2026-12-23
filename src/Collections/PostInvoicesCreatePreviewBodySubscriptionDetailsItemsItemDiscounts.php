<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Items\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
