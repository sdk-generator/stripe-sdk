<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Issuing\Cardholders\Get\{QueryStatus, QueryType};

final class GetIssuingCardholdersQuery extends QueryParams
{
    public int|Option1 $created;

    public string $email;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $phone_number;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;

    public QueryType $type;
}
