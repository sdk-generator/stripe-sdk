<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Topups;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Topups\Get\Query\Amount\Option1;
use \StripeSDK\DTOs\V1\Topups\Get\Query\Created\Option1 as CreatedOption1;
use \StripeSDK\Enums\V1\Topups\Get\QueryStatus;

final class Get extends QueryParams
{
    public int|Option1 $amount;

    public int|CreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public QueryStatus $status;
}
