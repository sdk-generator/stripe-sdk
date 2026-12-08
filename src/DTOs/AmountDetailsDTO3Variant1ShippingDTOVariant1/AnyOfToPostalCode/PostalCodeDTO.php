<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO3Variant1ShippingDTOVariant1\AnyOfToPostalCode;

final class PostalCodeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\PostalCodeDTO12Variant2\DTO12Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 10,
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
