<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post\SubscriptionData;

final class EffectiveDateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\DateDTOVariant1Enum::class, 'int', \StripeSDK\Enums\DateDTOVariant3Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'current_period_end',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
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
