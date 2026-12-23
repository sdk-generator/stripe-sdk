<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostTaxCalculationsBodyLineItemsItem;
use \TypedArray\TypedCollection;

final class PostTaxCalculationsBodyLineItems extends TypedCollection
{
    protected PostTaxCalculationsBodyLineItemsItem $type;
}
