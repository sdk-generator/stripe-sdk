<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\PaymentIntents\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'query',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'expand' => 'expand',
            'limit' => 'limit',
            'page' => 'page',
            'query' => 'query',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'page' => [
            'maxLength' => 5000,
        ],
        'query' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?string $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public string $query {
        set {
            $this->assigning('query', $value);
            $this->query = $value;
        }
    }

    public function __construct(string $query, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->query = $query;
        $this->validateLevel('request');
    }
}
