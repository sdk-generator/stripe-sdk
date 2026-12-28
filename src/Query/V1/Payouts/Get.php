<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Payouts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Payouts\Get\Query\ArrivalDate\Option1;
use \StripeSDK\DTOs\V1\Payouts\Get\Query\Created\Option1 as CreatedOption1;

final class Get extends QueryParams
{
    public int|Option1 $arrival_date;

    public int|CreatedOption1 $created;

    public string $destination;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $status;
}
