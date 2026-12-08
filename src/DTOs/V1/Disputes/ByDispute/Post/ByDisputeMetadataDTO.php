<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Disputes\ByDispute\Post;

final class ByDisputeMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByDisputeMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByDisputeMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
