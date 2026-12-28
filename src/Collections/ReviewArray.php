<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Review;
use \TypedArray\TypedCollection;

final class ReviewArray extends TypedCollection
{
    protected Review $type;
}
