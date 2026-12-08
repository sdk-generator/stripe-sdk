<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\Post;

final class ChargesMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ChargesMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ChargesMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
