<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions;

final class OptionsCryptoDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CryptoDTOVariant1DTO::class, \StripeSDK\Enums\CryptoDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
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
