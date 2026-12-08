<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions;

final class ByBankDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByBankDTO3Variant1\DTO3Variant1DTO::class, \StripeSDK\Enums\ByBankDTO3Variant2\DTO3Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
