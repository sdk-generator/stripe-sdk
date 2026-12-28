<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\BillingPortal\Configurations;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByConfiguration extends UriParams
{
    #[Length(max: 5000)]
    public string $configuration;
}
