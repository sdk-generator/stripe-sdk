<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceLinesLineItemIdBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
