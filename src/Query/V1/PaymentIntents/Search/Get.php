<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\PaymentIntents\Search;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $page;

    #[Required, Length(max: 5000)]
    public string $query;
}
