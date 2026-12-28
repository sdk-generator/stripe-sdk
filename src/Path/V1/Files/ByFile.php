<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Files;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByFile extends UriParams
{
    #[Length(max: 5000)]
    public string $file;
}
