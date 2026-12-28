<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Customers\ByCustomer;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class FundCashBalance extends UriParams
{
    #[Length(max: 5000)]
    public string $customer;
}
