<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Products;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
        'ids' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
        'url' => [
            'maxLength' => 5000,
        ],
    ];

    public ?bool $active;
    public ?\StripeSDK\DTOs\V1\Products\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\StringMaxLength5000Array $expand;
    public ?\StripeSDK\Collections\StringMaxLength5000Array $ids;
    public ?int $limit;
    public ?bool $shippable;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?string $url {
        set {
            $this->assigning('url', $value);
            $this->url = $value;
        }
    }

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $active = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Products\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\StringMaxLength5000Array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\StringMaxLength5000Array|null|\SDKGenerator\Runtime\Omitted $ids = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $shippable = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $url = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ids = $ids;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($shippable !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->shippable = $shippable;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($url !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->url = $url;
        }
        $this->validateLevel('request');
    }
}
