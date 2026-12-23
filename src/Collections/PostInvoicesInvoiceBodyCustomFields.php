<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceBodyCustomFields extends TypedCollection
{
    protected Item $type;
}
