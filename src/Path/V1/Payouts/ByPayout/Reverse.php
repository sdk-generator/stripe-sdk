<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Payouts\ByPayout;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Reverse extends UriParams
{
    #[Length(max: 5000)]
    public string $payout;
}
