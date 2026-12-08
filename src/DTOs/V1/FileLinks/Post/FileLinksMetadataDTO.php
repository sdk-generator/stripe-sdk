<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FileLinks\Post;

final class FileLinksMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\FileLinksMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\FileLinksMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
