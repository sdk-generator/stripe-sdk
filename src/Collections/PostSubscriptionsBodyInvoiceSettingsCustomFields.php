<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionsBodyInvoiceSettingsCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected PostSubscriptionsBodyInvoiceSettingsCustomFieldsItem $type;
}
