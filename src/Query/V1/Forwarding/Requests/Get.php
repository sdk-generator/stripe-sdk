<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Forwarding\Requests;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Forwarding\Requests\Get\Query\Created;

final class Get extends QueryParams
{
    public Created $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
