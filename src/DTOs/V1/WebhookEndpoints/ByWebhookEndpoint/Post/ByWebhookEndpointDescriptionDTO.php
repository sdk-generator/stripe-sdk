<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\WebhookEndpoints\ByWebhookEndpoint\Post;

final class ByWebhookEndpointDescriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ByWebhookEndpointDescriptionDTOVariant2\DescriptionDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
