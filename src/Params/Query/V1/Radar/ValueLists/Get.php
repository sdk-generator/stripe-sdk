<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Radar\ValueLists;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'alias' => [
            'maxLength' => 100,
        ],
        'contains' => [
            'maxLength' => 800,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $alias {
        set {
            $this->assigning('alias', $value);
            $this->alias = $value;
        }
    }
    public ?string $contains {
        set {
            $this->assigning('contains', $value);
            $this->contains = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\Radar\ValueLists\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\StringMaxLength5000Array $expand;
    public ?int $limit;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $alias = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $contains = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Radar\ValueLists\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\StringMaxLength5000Array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($alias !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->alias = $alias;
        }
        if ($contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->contains = $contains;
        }
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
        }
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        $this->validateLevel('request');
    }
}
