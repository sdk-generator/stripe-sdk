<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post;

final class CustomersMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CustomersMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\CustomersMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
