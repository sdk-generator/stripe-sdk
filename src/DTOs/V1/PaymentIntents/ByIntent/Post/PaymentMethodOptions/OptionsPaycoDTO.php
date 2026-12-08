<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions;

final class OptionsPaycoDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsPaycoDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\OptionsPaycoDTO2Variant2\DTO2Variant2Enum::class];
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
