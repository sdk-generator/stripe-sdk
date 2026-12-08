<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

final class DTOVariant1ValueDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ValueDTOVariant1Collection::class, \StripeSDK\Enums\ValueDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'object',
                ],
                'required' => [
                    'payout_method',
                    'type',
                ],
                'enum' => [
                    'type' => [
                        'transfer_all',
                        'transfer_up_to_amount',
                    ],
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
