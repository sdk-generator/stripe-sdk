<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions;

final class OptionsAlipayDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AlipayDTOVariant1DTO::class, \StripeSDK\Enums\AlipayDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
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
