<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetIssuingPersonalizationDesignsQueryPreferences;
use \StripeSDK\Enums\Status26;

final class GetIssuingPersonalizationDesignsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public StringMap $lookup_keys;

    public GetIssuingPersonalizationDesignsQueryPreferences $preferences;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status26 $status;
}
