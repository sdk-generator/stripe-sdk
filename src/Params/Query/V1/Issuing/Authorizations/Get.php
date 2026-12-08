<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Issuing\Authorizations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'card' => 'card',
            'cardholder' => 'cardholder',
            'created' => 'created',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'starting_after' => 'starting_after',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'card' => [
            'maxLength' => 5000,
        ],
        'cardholder' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $card {
        set {
            $this->assigning('card', $value);
            $this->card = $value;
        }
    }
    public ?string $cardholder {
        set {
            $this->assigning('cardholder', $value);
            $this->cardholder = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\Issuing\Authorizations\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Issuing\Authorizations\Get\Query\QueryStatusEnum $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $card = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $cardholder = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Issuing\Authorizations\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Issuing\Authorizations\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($card !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->card = $card;
        }
        if ($cardholder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cardholder = $cardholder;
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
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
