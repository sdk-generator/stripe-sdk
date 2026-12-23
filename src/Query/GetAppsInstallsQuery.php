<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetAppsInstallsQueryCreatedOption1;
use \StripeSDK\Enums\{Channel2, Status};

final class GetAppsInstallsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $app;

    public bool $approval_required;

    public Channel2 $channel;

    public int|GetAppsInstallsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $created_by;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public Status $status;
}
