<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\PaymentLinks;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPaymentLink extends UriParams
{
    #[Length(max: 5000)]
    public string $payment_link;
}
