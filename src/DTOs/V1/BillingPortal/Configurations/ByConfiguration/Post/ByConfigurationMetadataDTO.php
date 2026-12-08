<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

final class ByConfigurationMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByConfigurationMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByConfigurationMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
