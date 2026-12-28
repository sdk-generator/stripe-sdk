<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\Cardholders;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCardholder extends UriParams
{
    #[Length(max: 5000)]
    public string $cardholder;
}
