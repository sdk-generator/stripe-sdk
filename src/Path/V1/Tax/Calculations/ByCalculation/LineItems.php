<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Tax\Calculations\ByCalculation;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class LineItems extends UriParams
{
    #[Length(max: 5000)]
    public string $calculation;
}
