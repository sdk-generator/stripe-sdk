<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\BalanceTransactions;

final class ByTransaction extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'transaction',
    ];

    public string $customer;
    public string $transaction;

    public function __construct(string $customer, string $transaction)
    {
        $this->customer = $customer;
        $this->transaction = $transaction;
        $this->validateLevel('request');
    }
}
