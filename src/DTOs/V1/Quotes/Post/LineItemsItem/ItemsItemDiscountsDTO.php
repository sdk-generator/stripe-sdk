<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post\LineItemsItem;

final class ItemsItemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsDTO6Variant1Array\DTO6Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsDTO6Variant2\DTO6Variant2Enum::class];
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
