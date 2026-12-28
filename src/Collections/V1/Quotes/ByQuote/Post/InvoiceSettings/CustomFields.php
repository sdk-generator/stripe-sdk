<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Quotes\ByQuote\Post\InvoiceSettings;

use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
