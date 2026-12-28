<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Tax\Calculations\ByCalculation\LineItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    #[Length(max: 500)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 500)]
    public string $starting_after;
}
