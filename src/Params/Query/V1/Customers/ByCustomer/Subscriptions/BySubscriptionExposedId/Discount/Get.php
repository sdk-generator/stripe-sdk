<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public ?\StripeSDK\Collections\StringMaxLength5000Array $expand;

    public function __construct(\StripeSDK\Collections\StringMaxLength5000Array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->validateLevel('request');
    }
}
