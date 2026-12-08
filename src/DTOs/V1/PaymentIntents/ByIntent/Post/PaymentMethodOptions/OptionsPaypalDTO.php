<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions;

final class OptionsPaypalDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsPaypalDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\OptionsPaypalDTO2Variant2\DTO2Variant2Enum::class];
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
