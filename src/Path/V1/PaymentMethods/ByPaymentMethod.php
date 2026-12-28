<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\PaymentMethods;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPaymentMethod extends UriParams
{
    #[Length(max: 5000)]
    public string $payment_method;
}
