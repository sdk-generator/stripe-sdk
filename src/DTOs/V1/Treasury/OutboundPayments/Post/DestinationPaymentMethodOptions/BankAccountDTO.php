<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodOptions;

final class BankAccountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BankAccountDTO23Variant1\DTO23Variant1DTO::class, \StripeSDK\Enums\BankAccountDTO23Variant2\DTO23Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'network' => [
                    'ach',
                    'us_domestic_wire',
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
