<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post;

final class BySessionMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BySessionMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\BySessionMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
