<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Customers\ByCustomer\Sources;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $object;

    public string $starting_after;
}
