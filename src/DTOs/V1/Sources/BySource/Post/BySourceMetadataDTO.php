<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post;

final class BySourceMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BySourceMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\BySourceMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
