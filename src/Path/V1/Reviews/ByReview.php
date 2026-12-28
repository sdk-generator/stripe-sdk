<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Reviews;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByReview extends UriParams
{
    #[Length(max: 5000)]
    public string $review;
}
