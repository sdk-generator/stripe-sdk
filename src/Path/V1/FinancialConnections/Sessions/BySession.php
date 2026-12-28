<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\FinancialConnections\Sessions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySession extends UriParams
{
    #[Length(max: 5000)]
    public string $session;
}
