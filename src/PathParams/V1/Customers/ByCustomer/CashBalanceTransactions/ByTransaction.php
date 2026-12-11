<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\CashBalanceTransactions;

final class ByTransaction extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'transaction',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
    ];

    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public string $transaction;

    public function __construct(string $customer, string $transaction)
    {
        $this->customer = $customer;
        $this->transaction = $transaction;
        $this->validateLevel('request');
    }
}
