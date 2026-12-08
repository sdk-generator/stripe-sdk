<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions;

final class OptionsEpsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\EpsDTOVariant1DTO::class, \StripeSDK\Enums\EpsDTOVariant2Enum::class];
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
