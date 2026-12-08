<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Issuing\PersonalizationDesigns;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'lookup_keys' => 'lookup_keys',
            'preferences' => 'preferences',
            'starting_after' => 'starting_after',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'lookup_keys' => 'nested',
        'preferences' => 'nested',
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
    public ?\StripeSDK\Collections\V1\Issuing\PersonalizationDesigns\Get\Query\LookupKeysCollection $lookup_keys;
    public ?\StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Query\QueryPreferencesDTO $preferences;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Issuing\PersonalizationDesigns\Get\Query\QueryStatusEnum $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\V1\Issuing\PersonalizationDesigns\Get\Query\LookupKeysCollection|null|\SDKGenerator\Runtime\Omitted $lookup_keys = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get\Query\QueryPreferencesDTO|null|\SDKGenerator\Runtime\Omitted $preferences = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Issuing\PersonalizationDesigns\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($lookup_keys !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lookup_keys = $lookup_keys;
        }
        if ($preferences !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->preferences = $preferences;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
