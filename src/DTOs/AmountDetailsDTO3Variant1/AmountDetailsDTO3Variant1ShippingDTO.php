<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO3Variant1;

final class AmountDetailsDTO3Variant1ShippingDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AmountDetailsDTO3Variant1ShippingDTOVariant1\ShippingDTOVariant1DTO::class, \StripeSDK\Enums\AmountDetailsDTO3Variant1ShippingDTOVariant2\ShippingDTOVariant2Enum::class];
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
