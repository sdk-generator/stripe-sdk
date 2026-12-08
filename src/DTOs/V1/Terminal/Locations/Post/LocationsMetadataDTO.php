<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Locations\Post;

final class LocationsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\LocationsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\LocationsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
