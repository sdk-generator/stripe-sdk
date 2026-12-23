<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyInvoiceCreationInvoiceDataCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyInvoiceCreationInvoiceDataCustomFields extends TypedCollection
{
    protected PostCheckoutSessionsBodyInvoiceCreationInvoiceDataCustomFieldsItem $type;
}
