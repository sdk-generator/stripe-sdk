<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Cards\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Issuing\Cards\Get\{QueryStatus, QueryType};

final class GetIssuingCardsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $cardholder;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public int $exp_month;

    public int $exp_year;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $last4;

    public int $limit;

    #[Length(max: 5000)]
    public string $personalization_design;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;

    public QueryType $type;
}
