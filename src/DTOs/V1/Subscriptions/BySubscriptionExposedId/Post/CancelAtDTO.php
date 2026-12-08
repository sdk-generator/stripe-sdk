<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post;

final class CancelAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\CancelAtDTO5Variant2\DTO5Variant2Enum::class, \StripeSDK\Enums\DTO5Variant3Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'max_billed_until',
                    'max_period_end',
                    'min_period_end',
                ],
            ],
        ],
    ];
}
