<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetAppsSecretsFindQueryScope;

final class GetAppsSecretsFindQuery extends QueryParams
{
    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Required]
    public GetAppsSecretsFindQueryScope $scope;
}
