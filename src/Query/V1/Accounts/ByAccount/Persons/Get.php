<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Accounts\ByAccount\Persons;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Get\Query\Relationship;

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public Relationship $relationship;

    #[Length(max: 5000)]
    public string $starting_after;
}
