<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Quotes;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByQuote extends UriParams
{
    #[Length(max: 5000)]
    public string $quote;
}
