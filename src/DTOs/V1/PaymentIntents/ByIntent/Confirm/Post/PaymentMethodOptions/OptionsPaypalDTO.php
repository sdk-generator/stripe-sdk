<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

final class OptionsPaypalDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsPaypalDTO3Variant1\DTO3Variant1DTO::class, \StripeSDK\Enums\OptionsPaypalDTO3Variant2\DTO3Variant2Enum::class];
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
                'preferred_locale' => [
                    'cs-CZ',
                    'da-DK',
                    'de-AT',
                    'de-DE',
                    'de-LU',
                    'el-GR',
                    'en-GB',
                    'en-US',
                    'es-ES',
                    'fi-FI',
                    'fr-BE',
                    'fr-FR',
                    'fr-LU',
                    'hu-HU',
                    'it-IT',
                    'nl-BE',
                    'nl-NL',
                    'pl-PL',
                    'pt-PT',
                    'sk-SK',
                    'sv-SE',
                ],
                'setup_future_usage' => [
                    '',
                    'none',
                    'off_session',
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
