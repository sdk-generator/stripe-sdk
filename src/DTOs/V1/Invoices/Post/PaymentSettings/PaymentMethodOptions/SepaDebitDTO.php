<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions;

final class SepaDebitDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\SepaDebitDTO14Variant1\DTO14Variant1DTO::class, \StripeSDK\Enums\DTO14Variant2Enum::class];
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
