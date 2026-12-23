<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyInvoiceCreationInvoiceDataCustomFields extends TypedCollection
{
    protected Item $type;
}
