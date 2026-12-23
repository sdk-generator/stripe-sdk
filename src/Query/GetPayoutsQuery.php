<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetPayoutsQueryArrivalDateOption1, GetPayoutsQueryCreatedOption1};

final class GetPayoutsQuery extends QueryParams
{
    public int|GetPayoutsQueryArrivalDateOption1 $arrival_date;

    public int|GetPayoutsQueryCreatedOption1 $created;

    public string $destination;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $status;
}
