<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\TaxIds;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'id',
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
    public string $id;

    public function __construct(string $customer, string $id)
    {
        $this->customer = $customer;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
