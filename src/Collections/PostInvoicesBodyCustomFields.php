<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostInvoicesBodyCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesBodyCustomFields extends TypedCollection
{
    protected PostInvoicesBodyCustomFieldsItem $type;
}
