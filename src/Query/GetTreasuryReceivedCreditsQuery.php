<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetTreasuryReceivedCreditsQueryLinkedFlows;
use \StripeSDK\Enums\Status52;

final class GetTreasuryReceivedCreditsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public GetTreasuryReceivedCreditsQueryLinkedFlows $linked_flows;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status52 $status;
}
