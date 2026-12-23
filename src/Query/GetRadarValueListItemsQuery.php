<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetRadarValueListItemsQueryCreatedOption1;

final class GetRadarValueListItemsQuery extends QueryParams
{
    public int|GetRadarValueListItemsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 800)]
    public string $value;

    #[Required, Length(max: 5000)]
    public string $value_list;
}
