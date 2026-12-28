<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Charges\ByCharge\Refunds;

use \SDKRuntime\Request\UriParams;

final class ByRefund extends UriParams
{
    public string $charge;

    public string $refund;
}
