<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\WebhookEndpoints\Post;

final class WebhookEndpointsDescriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\WebhookEndpointsDescriptionDTOVariant2\DescriptionDTOVariant2Enum::class];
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
