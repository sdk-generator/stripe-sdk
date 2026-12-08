<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post;

final class ByItemMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByItemMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByItemMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
