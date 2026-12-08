<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKlarnaDTOVariant1;

final class OptionsKlarnaDTOVariant1SubscriptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\OptionsKlarnaDTOVariant1SubscriptionsDTOVariant1Array\SubscriptionsDTOVariant1Collection::class, \StripeSDK\Enums\OptionsKlarnaDTOVariant1SubscriptionsDTOVariant2\SubscriptionsDTOVariant2Enum::class];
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
