<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Charges\ByCharge;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Dispute extends UriParams
{
    #[Length(max: 5000)]
    public string $charge;
}
