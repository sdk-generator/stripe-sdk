<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions;

final class BankAccountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BankAccountDTO13Variant1\DTO13Variant1DTO::class, \StripeSDK\Enums\BankAccountDTO13Variant2\DTO13Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'verification_method' => [
                    'automatic',
                    'instant',
                    'microdeposits',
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
