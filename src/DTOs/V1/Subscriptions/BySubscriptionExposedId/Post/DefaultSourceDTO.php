<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post;

final class DefaultSourceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\DefaultSourceDTO6Variant2\DTO6Variant2Enum::class];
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
