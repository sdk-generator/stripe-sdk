<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ShippingDetailsDTOVariant1;

final class ShippingDetailsDTOVariant1PhoneDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ShippingDetailsDTOVariant1PhoneDTOVariant2\PhoneDTOVariant2Enum::class];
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
