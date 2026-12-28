<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\ByInvoice\RemoveLines\Post;

use \StripeSDK\DTOs\V1\Invoices\ByInvoice\RemoveLines\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
