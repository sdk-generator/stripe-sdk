<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Billing\CreditBalanceTransactions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $credit_grant;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
