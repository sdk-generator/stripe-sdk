<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKlarnaDTO3Variant1;

final class OptionsKlarnaDTO3Variant1SubscriptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\OptionsKlarnaDTO3Variant1SubscriptionsDTOVariant1Array\SubscriptionsDTOVariant1Collection::class, \StripeSDK\Enums\OptionsKlarnaDTO3Variant1SubscriptionsDTOVariant2\SubscriptionsDTOVariant2Enum::class];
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
                    'interval',
                    'reference',
                ],
                'enum' => [
                    'interval' => [
                        'day',
                        'month',
                        'week',
                        'year',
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
