<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class GetPaymentIntentsIntentQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $client_secret;

    public StringMap $expand;
}
