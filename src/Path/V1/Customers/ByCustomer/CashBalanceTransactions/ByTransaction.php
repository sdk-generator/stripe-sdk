<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Customers\ByCustomer\CashBalanceTransactions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByTransaction extends UriParams
{
    #[Length(max: 5000)]
    public string $customer;

    public string $transaction;
}
