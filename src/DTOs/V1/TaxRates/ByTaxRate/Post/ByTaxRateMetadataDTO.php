<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TaxRates\ByTaxRate\Post;

final class ByTaxRateMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByTaxRateMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByTaxRateMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
