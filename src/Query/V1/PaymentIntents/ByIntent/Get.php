<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\PaymentIntents\ByIntent;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $client_secret;

    public StringMap $expand;
}
