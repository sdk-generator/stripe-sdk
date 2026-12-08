<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'expand' => 'expand',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;

    public function __construct(\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->validateLevel('request');
    }
}
