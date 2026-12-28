<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Entitlements\ActiveEntitlements;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    #[Required, Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
