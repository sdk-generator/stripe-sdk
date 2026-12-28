<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Climate\Suppliers;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySupplier extends UriParams
{
    #[Length(max: 5000)]
    public string $supplier;
}
