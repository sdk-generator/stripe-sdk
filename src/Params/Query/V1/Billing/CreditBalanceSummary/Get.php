<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Billing\CreditBalanceSummary;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'filter',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'customer' => 'customer',
            'customer_account' => 'customer_account',
            'expand' => 'expand',
            'filter' => 'filter',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'filter' => 'nested',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'customer_account' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public ?string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public \StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\QueryFilterDTO $filter;

    public function __construct(\StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\QueryFilterDTO $filter, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer_account = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($customer !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer = $customer;
        }
        if ($customer_account !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer_account = $customer_account;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->filter = $filter;
        $this->validateLevel('request');
    }
}
