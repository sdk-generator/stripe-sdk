<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Review;
use \TypedArray\TypedCollection;

final class GetReviewsResponse200Data extends TypedCollection
{
    protected Review $type;
}
