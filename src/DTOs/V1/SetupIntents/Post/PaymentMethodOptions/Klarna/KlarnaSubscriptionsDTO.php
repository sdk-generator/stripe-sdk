<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\Klarna;

final class KlarnaSubscriptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\KlarnaSubscriptionsDTO2Variant1Array\DTO2Variant1Collection::class, \StripeSDK\Enums\KlarnaSubscriptionsDTO2Variant2\DTO2Variant2Enum::class];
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
