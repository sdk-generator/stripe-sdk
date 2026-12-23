<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\TaxIds\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyCustomerDetailsTaxIds extends TypedCollection
{
    protected Item $type;
}
