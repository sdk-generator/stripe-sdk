<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Accounts\ByAccount\Capabilities;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCapability extends UriParams
{
    #[Length(max: 5000)]
    public string $account;

    public string $capability;
}
