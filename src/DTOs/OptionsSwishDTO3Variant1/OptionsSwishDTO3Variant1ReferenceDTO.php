<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsSwishDTO3Variant1;

final class OptionsSwishDTO3Variant1ReferenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OptionsSwishDTO3Variant1ReferenceDTOVariant2\ReferenceDTOVariant2Enum::class];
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
