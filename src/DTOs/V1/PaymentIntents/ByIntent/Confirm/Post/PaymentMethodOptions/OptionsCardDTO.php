<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

final class OptionsCardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsCardDTO7Variant1\DTO7Variant1DTO::class, \StripeSDK\Enums\OptionsCardDTO7Variant2\DTO7Variant2Enum::class];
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
                'network' => [
                    'amex',
                    'cartes_bancaires',
                    'diners',
                    'discover',
                    'eftpos_au',
                    'girocard',
                    'interac',
                    'jcb',
                    'link',
                    'mastercard',
                    'unionpay',
                    'unknown',
                    'visa',
                ],
                'request_extended_authorization' => [
                    'if_available',
                    'never',
                ],
                'request_incremental_authorization' => [
                    'if_available',
                    'never',
                ],
                'request_multicapture' => [
                    'if_available',
                    'never',
                ],
                'request_overcapture' => [
                    'if_available',
                    'never',
                ],
                'request_three_d_secure' => [
                    'any',
                    'automatic',
                    'challenge',
                ],
                'setup_future_usage' => [
                    '',
                    'none',
                    'off_session',
                    'on_session',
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
