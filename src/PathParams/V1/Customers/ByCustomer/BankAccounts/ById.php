<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\BankAccounts;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'id',
    ];

    public string $customer;
    public string $id;

    public function __construct(string $customer, string $id)
    {
        $this->customer = $customer;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
