<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\WebhookEndpoints\Post;

final class WebhookEndpointsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\WebhookEndpointsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\WebhookEndpointsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
