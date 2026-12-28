<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Radar\EarlyFraudWarnings;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByEarlyFraudWarning extends UriParams
{
    #[Length(max: 5000)]
    public string $early_fraud_warning;
}
