<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Terminal\Readers\ByReader;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class SucceedInputCollection extends UriParams
{
    #[Length(max: 5000)]
    public string $reader;
}
