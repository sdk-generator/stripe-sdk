<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups\ByTopup\Post;

final class ByTopupMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByTopupMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByTopupMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
