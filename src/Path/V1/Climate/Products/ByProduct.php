<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Climate\Products;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByProduct extends UriParams
{
    #[Length(max: 5000)]
    public string $product;
}
