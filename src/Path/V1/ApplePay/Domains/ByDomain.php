<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\ApplePay\Domains;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByDomain extends UriParams
{
    #[Length(max: 5000)]
    public string $domain;
}
