<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Customers;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCustomer extends UriParams
{
    #[Length(max: 5000)]
    public string $customer;
}
