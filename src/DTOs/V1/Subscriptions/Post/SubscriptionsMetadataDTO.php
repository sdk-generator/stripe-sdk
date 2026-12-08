<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post;

final class SubscriptionsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\SubscriptionsMetadataDTO2Variant1Map\DTO2Variant1Map::class, \StripeSDK\Enums\SubscriptionsMetadataDTO2Variant2\DTO2Variant2Enum::class];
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
