<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate;

final class AllowedUpdatesDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\DTO4Variant1Collection::class, \StripeSDK\Enums\AllowedUpdatesDTO4Variant2\DTO4Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'string',
                ],
                'rules' => [
                    'enum' => [
                        'price',
                        'promotion_code',
                        'quantity',
                    ],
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
