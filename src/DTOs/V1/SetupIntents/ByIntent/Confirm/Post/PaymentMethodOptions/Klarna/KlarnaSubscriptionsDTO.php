<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna;

final class KlarnaSubscriptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\KlarnaSubscriptionsDTO4Variant1Array\DTO4Variant1Collection::class, \StripeSDK\Enums\KlarnaSubscriptionsDTO4Variant2\DTO4Variant2Enum::class];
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
