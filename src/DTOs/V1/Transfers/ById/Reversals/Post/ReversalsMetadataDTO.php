<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Transfers\ById\Reversals\Post;

final class ReversalsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ReversalsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ReversalsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
