<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Accounts\ByAccount\Persons;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'relationship' => 'relationship',
            'starting_after' => 'starting_after',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'relationship' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?\StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Get\Query\QueryRelationshipDTO $relationship;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Get\Query\QueryRelationshipDTO|null|\SDKGenerator\Runtime\Omitted $relationship = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($relationship !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->relationship = $relationship;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        $this->validateLevel('request');
    }
}
