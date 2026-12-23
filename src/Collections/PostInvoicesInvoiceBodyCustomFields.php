<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesInvoiceBodyCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceBodyCustomFields extends TypedCollection
{
    protected PostInvoicesInvoiceBodyCustomFieldsItem $type;
}
