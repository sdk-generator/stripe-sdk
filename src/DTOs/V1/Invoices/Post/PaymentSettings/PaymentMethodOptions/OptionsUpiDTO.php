<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions;

final class OptionsUpiDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsUpiDTO3Variant1\DTO3Variant1DTO::class, \StripeSDK\Enums\OptionsUpiDTO3Variant2\DTO3Variant2Enum::class];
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
