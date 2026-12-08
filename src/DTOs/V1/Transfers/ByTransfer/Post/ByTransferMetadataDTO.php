<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Transfers\ByTransfer\Post;

final class ByTransferMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByTransferMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByTransferMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
