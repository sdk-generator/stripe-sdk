<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EnhancedEvidenceDTOVariant1\VisaCompellingEvidence3\DisputedTransaction\ShippingAddress;

final class AddressCountryDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\CountryDTOVariant2Enum::class];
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
