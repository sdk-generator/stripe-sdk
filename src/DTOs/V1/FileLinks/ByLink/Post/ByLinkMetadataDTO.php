<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FileLinks\ByLink\Post;

final class ByLinkMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByLinkMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByLinkMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
