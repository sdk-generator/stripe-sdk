<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post;

final class PauseCollectionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PauseCollectionDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\PauseCollectionDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'behavior',
            ],
            'enum' => [
                'behavior' => [
                    'keep_as_draft',
                    'mark_uncollectible',
                    'void',
                ],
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
