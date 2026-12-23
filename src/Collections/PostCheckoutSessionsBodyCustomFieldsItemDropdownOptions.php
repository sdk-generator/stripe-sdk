<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomFields\Item\Dropdown\Options\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyCustomFieldsItemDropdownOptions extends TypedCollection
{
    protected Item $type;
}
