<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostQuotesBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
