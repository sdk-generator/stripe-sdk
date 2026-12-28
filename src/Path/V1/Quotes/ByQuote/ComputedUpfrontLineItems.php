<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Quotes\ByQuote;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ComputedUpfrontLineItems extends UriParams
{
    #[Length(max: 5000)]
    public string $quote;
}
