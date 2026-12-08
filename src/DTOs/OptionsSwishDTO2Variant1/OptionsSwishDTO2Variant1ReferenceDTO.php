<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsSwishDTO2Variant1;

final class OptionsSwishDTO2Variant1ReferenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OptionsSwishDTO2Variant1ReferenceDTOVariant2\ReferenceDTOVariant2Enum::class];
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
