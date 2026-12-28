<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\PaymentMethods\ByPaymentMethod;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Attach extends UriParams
{
    #[Length(max: 5000)]
    public string $payment_method;
}
