<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Apps\Installs\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Apps\Installs\Get\{QueryChannel, QueryStatus};

final class GetAppsInstallsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $app;

    public bool $approval_required;

    public QueryChannel $channel;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $created_by;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public QueryStatus $status;
}
