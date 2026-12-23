<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class CustomerIdPath4c6d1c34 extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $customer;

    #[Required, Length(max: 500)]
    public string $id;
}
