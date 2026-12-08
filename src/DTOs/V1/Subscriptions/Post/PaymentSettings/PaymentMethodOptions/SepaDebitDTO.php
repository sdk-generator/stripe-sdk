<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;

final class SepaDebitDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\SepaDebitDTO19Variant1\DTO19Variant1DTO::class, \StripeSDK\Enums\SepaDebitDTO19Variant2\DTO19Variant2Enum::class];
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
