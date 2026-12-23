<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostCustomersBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
