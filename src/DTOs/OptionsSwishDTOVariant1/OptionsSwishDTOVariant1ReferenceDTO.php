<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsSwishDTOVariant1;

final class OptionsSwishDTOVariant1ReferenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OptionsSwishDTOVariant1ReferenceDTOVariant2\ReferenceDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
