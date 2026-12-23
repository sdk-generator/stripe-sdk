<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCustomersBodyInvoiceSettingsCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostCustomersBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected PostCustomersBodyInvoiceSettingsCustomFieldsItem $type;
}
