<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions;

final class BankAccountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BankAccountDTO24Variant1\DTO24Variant1DTO::class, \StripeSDK\Enums\BankAccountDTO24Variant2\DTO24Variant2Enum::class];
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
