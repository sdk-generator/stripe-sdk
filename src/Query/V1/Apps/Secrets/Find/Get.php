<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Apps\Secrets\Find;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Apps\Secrets\Find\Get\Query\Scope;

final class Get extends QueryParams
{
    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Required]
    public Scope $scope;
}
