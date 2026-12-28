<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Apps\Secrets;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Apps\Secrets\Get\Query\Scope;

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Required]
    public Scope $scope;

    #[Length(max: 5000)]
    public string $starting_after;
}
