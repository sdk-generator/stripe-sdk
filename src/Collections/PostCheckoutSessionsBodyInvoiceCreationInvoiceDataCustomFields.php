<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyInvoiceCreationInvoiceDataCustomFields extends TypedCollection
{
    protected Item $type;
}
