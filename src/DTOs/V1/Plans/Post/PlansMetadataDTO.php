<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Plans\Post;

final class PlansMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PlansMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\PlansMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
