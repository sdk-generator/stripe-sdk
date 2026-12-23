<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Customers\ByCustomer\PaymentMethods\Get\{QueryAllowRedisplay, QueryType};

final class GetCustomersCustomerPaymentMethodsQuery extends QueryParams
{
    public QueryAllowRedisplay $allow_redisplay;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryType $type;
}
