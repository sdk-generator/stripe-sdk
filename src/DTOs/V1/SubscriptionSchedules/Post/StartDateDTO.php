<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post;

final class StartDateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\StartDateDTO6Variant2\DTO6Variant2Enum::class];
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
                'maxLength' => 5000,
                'enum' => [
                    'now',
                ],
            ],
        ],
    ];
}
