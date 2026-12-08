<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\Post;

final class ByReaderMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByReaderMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByReaderMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
