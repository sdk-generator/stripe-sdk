<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostQuotesBodyLineItemsItem;
use \TypedArray\TypedCollection;

final class PostQuotesBodyLineItems extends TypedCollection
{
    protected PostQuotesBodyLineItemsItem $type;
}
