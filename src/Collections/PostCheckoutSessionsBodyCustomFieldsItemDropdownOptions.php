<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyCustomFieldsItemDropdownOptionsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyCustomFieldsItemDropdownOptions extends TypedCollection
{
    protected PostCheckoutSessionsBodyCustomFieldsItemDropdownOptionsItem $type;
}
