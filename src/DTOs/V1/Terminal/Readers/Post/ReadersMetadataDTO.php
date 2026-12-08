<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\Post;

final class ReadersMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ReadersMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ReadersMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
