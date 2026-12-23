<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Resolution2, Status61};

final class GetTreasuryDebitReversalsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    #[Length(max: 5000)]
    public string $received_debit;

    public Resolution2 $resolution;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status61 $status;
}
