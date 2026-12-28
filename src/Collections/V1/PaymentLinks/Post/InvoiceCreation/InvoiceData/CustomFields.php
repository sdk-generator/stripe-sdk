<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
