<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataCustomFields extends TypedCollection
{
    protected Item $type;
}
