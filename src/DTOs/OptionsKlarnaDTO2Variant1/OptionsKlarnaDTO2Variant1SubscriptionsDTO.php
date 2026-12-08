<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKlarnaDTO2Variant1;

final class OptionsKlarnaDTO2Variant1SubscriptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\OptionsKlarnaDTO2Variant1SubscriptionsDTOVariant1Array\SubscriptionsDTOVariant1Collection::class, \StripeSDK\Enums\OptionsKlarnaDTO2Variant1SubscriptionsDTOVariant2\SubscriptionsDTOVariant2Enum::class];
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
