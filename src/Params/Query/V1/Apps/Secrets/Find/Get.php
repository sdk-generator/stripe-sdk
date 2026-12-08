<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Apps\Secrets\Find;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
        'scope',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'expand' => 'expand',
            'name' => 'name',
            'scope' => 'scope',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'scope' => 'nested',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Apps\Secrets\Find\Get\Query\QueryScopeDTO $scope;

    public function __construct(string $name, \StripeSDK\DTOs\V1\Apps\Secrets\Find\Get\Query\QueryScopeDTO $scope, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->name = $name;
        $this->scope = $scope;
        $this->validateLevel('request');
    }
}
