<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\CreatePreview\Post;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItems\Item;
use \TypedArray\TypedCollection;

final class InvoiceItems extends TypedCollection
{
    protected Item $type;
}
