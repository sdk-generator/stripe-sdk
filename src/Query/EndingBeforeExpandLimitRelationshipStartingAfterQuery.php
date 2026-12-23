<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\EndingBeforeExpandLimitRelationshipStartingAfterQueryRelationship;

final class EndingBeforeExpandLimitRelationshipStartingAfterQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public EndingBeforeExpandLimitRelationshipStartingAfterQueryRelationship $relationship;

    #[Length(max: 5000)]
    public string $starting_after;
}
