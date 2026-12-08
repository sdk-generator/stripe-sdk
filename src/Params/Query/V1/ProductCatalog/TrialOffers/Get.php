<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\ProductCatalog\TrialOffers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'active' => 'active',
            'created' => 'created',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'prices' => 'prices',
            'starting_after' => 'starting_after',
        ],
    ];

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
        'prices' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?bool $active;
    public ?\StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $prices;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $active = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $prices = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($active !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->active = $active;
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
        if ($prices !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->prices = $prices;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        $this->validateLevel('request');
    }
}
