<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\MethodOptionsDTOVariant1CardDTOVariant1RestrictionsDTOVariant1;

final class BrandsBlockedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\BlockedDTOVariant1Collection::class, \StripeSDK\Enums\BlockedDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'string',
                ],
                'rules' => [
                    'enum' => [
                        'american_express',
                        'discover_global_network',
                        'mastercard',
                        'visa',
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
