<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions;

final class OptionsSequraDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\SequraDTOVariant1DTO::class, \StripeSDK\Enums\SequraDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'capture_method' => [
                    '',
                    'manual',
                ],
                'setup_future_usage' => [
                    'none',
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
