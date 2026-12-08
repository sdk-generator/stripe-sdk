<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO3Variant1;

final class AmountDetailsDTO3Variant1TaxDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AmountDetailsDTO3Variant1TaxDTOVariant1\TaxDTOVariant1DTO::class, \StripeSDK\Enums\AmountDetailsDTO3Variant1TaxDTOVariant2\TaxDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'total_tax_amount',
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
