<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post;

final class ShippingOptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ShippingOptionsDTOVariant1Array\OptionsDTOVariant1Collection::class, \StripeSDK\Enums\ShippingOptionsDTOVariant2\OptionsDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'deep' => [
                    'shipping_rate_data' => [
                        'json' => [
                            'object',
                        ],
                        'required' => [
                            'display_name',
                        ],
                        'enum' => [
                            'tax_behavior' => [
                                'exclusive',
                                'inclusive',
                                'unspecified',
                            ],
                            'type' => [
                                'fixed_amount',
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
