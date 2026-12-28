<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
