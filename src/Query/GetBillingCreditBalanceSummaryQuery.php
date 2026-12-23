<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\Filter;

final class GetBillingCreditBalanceSummaryQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap $expand;

    #[Required]
    public Filter $filter;
}
