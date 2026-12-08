<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\PaymentIntents\ByIntent;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'client_secret' => 'client_secret',
            'expand' => 'expand',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'client_secret' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $client_secret {
        set {
            $this->assigning('client_secret', $value);
            $this->client_secret = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $client_secret = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($client_secret !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->client_secret = $client_secret;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->validateLevel('request');
    }
}
