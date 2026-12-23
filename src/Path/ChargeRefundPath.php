<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ChargeRefundPath extends UriParams
{
    #[Required]
    public string $charge;

    #[Required]
    public string $refund;
}
