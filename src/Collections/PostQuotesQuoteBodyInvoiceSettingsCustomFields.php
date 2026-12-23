<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostQuotesQuoteBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
