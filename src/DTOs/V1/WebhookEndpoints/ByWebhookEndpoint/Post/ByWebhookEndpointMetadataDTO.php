<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\WebhookEndpoints\ByWebhookEndpoint\Post;

final class ByWebhookEndpointMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByWebhookEndpointMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByWebhookEndpointMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
