<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO3Variant1ShippingDTOVariant1;

final class AmountDetailsDTO3Variant1ShippingDTOVariant1AmountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\AmountDetailsDTO3Variant1ShippingDTOVariant1AmountDTOVariant2\AmountDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
