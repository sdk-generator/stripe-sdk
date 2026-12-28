<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Customers\ByCustomer\PaymentMethods;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CardAllowRedisplay;
use \StripeSDK\Enums\V1\Customers\ByCustomer\PaymentMethods\Get\QueryType;

final class Get extends QueryParams
{
    public CardAllowRedisplay $allow_redisplay;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryType $type;
}
