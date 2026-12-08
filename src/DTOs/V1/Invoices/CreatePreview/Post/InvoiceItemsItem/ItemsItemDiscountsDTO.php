<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItemsItem;

final class ItemsItemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ItemsItemDiscountsDTO3Variant1Array\DTO3Variant1Collection::class, \StripeSDK\Enums\ItemsItemDiscountsDTO3Variant2\DTO3Variant2Enum::class];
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
