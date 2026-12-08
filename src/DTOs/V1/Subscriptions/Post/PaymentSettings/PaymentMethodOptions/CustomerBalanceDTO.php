<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;

final class CustomerBalanceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CustomerBalanceDTO9Variant1\DTO9Variant1DTO::class, \StripeSDK\Enums\CustomerBalanceDTO9Variant2\DTO9Variant2Enum::class];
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
