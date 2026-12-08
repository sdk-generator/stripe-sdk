<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\MethodOptionsDTOVariant1;

final class MethodOptionsDTOVariant1CardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\MethodOptionsDTOVariant1CardDTOVariant1\CardDTOVariant1DTO::class, \StripeSDK\Enums\MethodOptionsDTOVariant1CardDTOVariant2\CardDTOVariant2Enum::class];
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
