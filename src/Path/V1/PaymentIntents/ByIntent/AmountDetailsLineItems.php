<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\PaymentIntents\ByIntent;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class AmountDetailsLineItems extends UriParams
{
    #[Length(max: 5000)]
    public string $intent;
}
