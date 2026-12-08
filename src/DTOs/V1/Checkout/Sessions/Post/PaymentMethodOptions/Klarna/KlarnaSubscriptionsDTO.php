<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Klarna;

final class KlarnaSubscriptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\SubscriptionsDTOVariant1Collection::class, \StripeSDK\Enums\SubscriptionsDTOVariant2Enum::class];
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
                    'next_billing',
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
