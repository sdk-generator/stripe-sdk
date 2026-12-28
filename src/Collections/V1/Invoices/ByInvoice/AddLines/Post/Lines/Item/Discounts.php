<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\ByInvoice\AddLines\Post\Lines\Item;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\Lines\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
