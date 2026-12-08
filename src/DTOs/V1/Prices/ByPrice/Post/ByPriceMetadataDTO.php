<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\ByPrice\Post;

final class ByPriceMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByPriceMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByPriceMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
