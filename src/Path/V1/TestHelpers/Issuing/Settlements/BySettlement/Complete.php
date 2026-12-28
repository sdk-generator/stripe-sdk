<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Issuing\Settlements\BySettlement;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Complete extends UriParams
{
    #[Length(max: 5000)]
    public string $settlement;
}
