<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Query\Preferences;
use \StripeSDK\Enums\V1\Issuing\PersonalizationDesigns\Get\QueryStatus;

final class GetIssuingPersonalizationDesignsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public StringMap $lookup_keys;

    public Preferences $preferences;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;
}
