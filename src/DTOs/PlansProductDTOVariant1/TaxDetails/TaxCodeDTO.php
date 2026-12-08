<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PlansProductDTOVariant1\TaxDetails;

final class TaxCodeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\TaxCodeDTO12Variant2\DTO12Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
