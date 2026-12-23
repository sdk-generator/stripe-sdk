<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostQuotesBodyInvoiceSettingsCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostQuotesBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected PostQuotesBodyInvoiceSettingsCustomFieldsItem $type;
}
