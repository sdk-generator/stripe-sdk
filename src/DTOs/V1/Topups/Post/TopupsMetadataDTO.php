<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups\Post;

final class TopupsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\TopupsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\TopupsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
