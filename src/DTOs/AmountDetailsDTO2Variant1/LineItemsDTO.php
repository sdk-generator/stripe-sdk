<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO2Variant1;

final class LineItemsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\LineItemsDTO2Variant1Array\DTO2Variant1Collection::class, \StripeSDK\Enums\LineItemsDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'required' => [
                    'product_name',
                    'quantity',
                    'unit_cost',
                ],
                'deep' => [
                    'payment_method_options' => [
                        'json' => [
                            'object',
                        ],
                        'deep' => [
                            'paypal' => [
                                'json' => [
                                    'object',
                                ],
                                'enum' => [
                                    'category' => [
                                        'digital_goods',
                                        'donation',
                                        'physical_goods',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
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
