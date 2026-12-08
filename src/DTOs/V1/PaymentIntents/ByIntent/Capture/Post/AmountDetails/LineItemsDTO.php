<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails;

final class LineItemsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\LineItemsDTO3Variant1Array\DTO3Variant1Collection::class, \StripeSDK\Enums\LineItemsDTO3Variant2\DTO3Variant2Enum::class];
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
