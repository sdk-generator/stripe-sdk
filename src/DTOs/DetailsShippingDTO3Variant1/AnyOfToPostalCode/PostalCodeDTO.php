<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\DetailsShippingDTO3Variant1\AnyOfToPostalCode;

final class PostalCodeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\PostalCodeDTO10Variant2\DTO10Variant2Enum::class];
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
