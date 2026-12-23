<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\ReceivedCredits\Get\Query\LinkedFlows;
use \StripeSDK\Enums\V1\Treasury\ReceivedCredits\Get\QueryStatus;

final class GetTreasuryReceivedCreditsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public LinkedFlows $linked_flows;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;
}
