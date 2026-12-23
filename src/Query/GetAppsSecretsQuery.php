<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetAppsSecretsQueryScope;

final class GetAppsSecretsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Required]
    public GetAppsSecretsQueryScope $scope;

    #[Length(max: 5000)]
    public string $starting_after;
}
