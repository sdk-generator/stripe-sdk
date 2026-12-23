<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class IdProductPathb2c7e6a8 extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $product;
}
