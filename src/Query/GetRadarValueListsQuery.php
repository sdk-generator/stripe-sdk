<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetRadarValueListsQueryCreatedOption1;

final class GetRadarValueListsQuery extends QueryParams
{
    #[Length(max: 100)]
    public string $alias;

    #[Length(max: 800)]
    public string $contains;

    public int|GetRadarValueListsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
