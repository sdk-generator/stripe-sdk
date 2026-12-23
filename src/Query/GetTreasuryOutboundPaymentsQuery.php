<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetTreasuryOutboundPaymentsQueryCreatedOption1;
use \StripeSDK\Enums\Status51;

final class GetTreasuryOutboundPaymentsQuery extends QueryParams
{
    public int|GetTreasuryOutboundPaymentsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status51 $status;
}
