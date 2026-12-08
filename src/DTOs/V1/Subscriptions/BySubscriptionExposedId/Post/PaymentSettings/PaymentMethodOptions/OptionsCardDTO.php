<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;

final class OptionsCardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsCardDTO9Variant1\DTO9Variant1DTO::class, \StripeSDK\Enums\OptionsCardDTO9Variant2\DTO9Variant2Enum::class];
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
