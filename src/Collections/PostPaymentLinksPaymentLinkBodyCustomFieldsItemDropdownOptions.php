<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item\Dropdown\Options\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyCustomFieldsItemDropdownOptions extends TypedCollection
{
    protected Item $type;
}
