<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;

final class OptionsCardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsCardDTO8Variant1\DTO8Variant1DTO::class, \StripeSDK\Enums\OptionsCardDTO8Variant2\DTO8Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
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
                'request_three_d_secure' => [
                    'any',
                    'automatic',
                    'challenge',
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
