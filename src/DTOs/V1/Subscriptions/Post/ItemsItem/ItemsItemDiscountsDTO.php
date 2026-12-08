<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\ItemsItem;

final class ItemsItemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsDTO10Variant1Array\DTO10Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsDTO10Variant2\DTO10Variant2Enum::class];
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
