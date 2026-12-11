<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\BankAccounts\ById;

final class Verify extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'id',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'id' => [
            'maxLength' => 5000,
        ],
    ];

    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }

    public function __construct(string $customer, string $id)
    {
        $this->customer = $customer;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
