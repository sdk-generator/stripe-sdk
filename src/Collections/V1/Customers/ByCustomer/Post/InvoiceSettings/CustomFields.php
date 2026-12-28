<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\ByCustomer\Post\InvoiceSettings;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
