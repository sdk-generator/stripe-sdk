<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Customers\ByCustomer\BalanceTransactions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BalanceTransactions\Get\Query\Created\Option1;

final class Get extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $invoice;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
