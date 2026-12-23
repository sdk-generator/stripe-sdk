<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostQuotesBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostQuotesBodyDiscounts extends TypedCollection
{
    protected PostQuotesBodyDiscountsItem $type;
}
