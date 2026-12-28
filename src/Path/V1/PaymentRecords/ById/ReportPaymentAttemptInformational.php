<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\PaymentRecords\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ReportPaymentAttemptInformational extends UriParams
{
    #[Length(max: 5000)]
    public string $id;
}
