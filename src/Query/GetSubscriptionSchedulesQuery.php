<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{
    GetSubscriptionSchedulesQueryCanceledAtOption1, GetSubscriptionSchedulesQueryCompletedAtOption1,
    GetSubscriptionSchedulesQueryCreatedOption1, GetSubscriptionSchedulesQueryReleasedAtOption1
};

final class GetSubscriptionSchedulesQuery extends QueryParams
{
    public int|GetSubscriptionSchedulesQueryCanceledAtOption1 $canceled_at;

    public int|GetSubscriptionSchedulesQueryCompletedAtOption1 $completed_at;

    public int|GetSubscriptionSchedulesQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public int|GetSubscriptionSchedulesQueryReleasedAtOption1 $released_at;

    public bool $scheduled;

    #[Length(max: 5000)]
    public string $starting_after;
}
