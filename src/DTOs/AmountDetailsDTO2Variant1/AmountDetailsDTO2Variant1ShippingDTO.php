<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO2Variant1;

final class AmountDetailsDTO2Variant1ShippingDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AmountDetailsDTO2Variant1ShippingDTOVariant1\ShippingDTOVariant1DTO::class, \StripeSDK\Enums\AmountDetailsDTO2Variant1ShippingDTOVariant2\ShippingDTOVariant2Enum::class];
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
