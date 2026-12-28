<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\Disputes;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByDispute extends UriParams
{
    #[Length(max: 5000)]
    public string $dispute;
}
