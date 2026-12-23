<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetProductsQueryCreatedOption1;

final class GetProductsQuery extends QueryParams
{
    public bool $active;

    public int|GetProductsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public StringMap $ids;

    public int $limit;

    public bool $shippable;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $url;
}
