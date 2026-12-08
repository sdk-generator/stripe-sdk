<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post;

final class CancelAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\CancelAtDTO4Variant2\DTO4Variant2Enum::class];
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
                    'max_billed_until',
                    'max_period_end',
                    'min_period_end',
                ],
            ],
        ],
    ];
}
