<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Prices\Get\Query\Recurring;
use \StripeSDK\DTOs\V1\Prices\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Prices\Get\QueryType;

final class GetPricesQuery extends QueryParams
{
    public bool $active;

    public int|Option1 $created;

    public string $currency;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public StringMap $lookup_keys;

    #[Length(max: 5000)]
    public string $product;

    public Recurring $recurring;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryType $type;
}
