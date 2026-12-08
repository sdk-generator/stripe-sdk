<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\ItemsItem;

final class ItemsItemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsDTO2Variant1Array\DTO2Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
