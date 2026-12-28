<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Entitlements\Features;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    public bool $archived;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $lookup_key;

    #[Length(max: 5000)]
    public string $starting_after;
}
