<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Payouts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPayout extends UriParams
{
    #[Length(max: 5000)]
    public string $payout;
}
