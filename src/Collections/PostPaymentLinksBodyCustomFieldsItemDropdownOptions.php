<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\CustomFields\Item\Dropdown\Options\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyCustomFieldsItemDropdownOptions extends TypedCollection
{
    protected Item $type;
}
