<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Plans;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPlan extends UriParams
{
    #[Length(max: 5000)]
    public string $plan;
}
