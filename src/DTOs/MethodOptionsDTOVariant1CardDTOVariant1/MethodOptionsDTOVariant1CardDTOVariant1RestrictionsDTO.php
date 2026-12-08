<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\MethodOptionsDTOVariant1CardDTOVariant1;

final class MethodOptionsDTOVariant1CardDTOVariant1RestrictionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RestrictionsDTOVariant1DTO::class, \StripeSDK\Enums\RestrictionsDTOVariant2Enum::class];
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
