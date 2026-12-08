<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate;

final class AllowedUpdatesDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\DTO2Variant1Collection::class, \StripeSDK\Enums\AllowedUpdatesDTO2Variant2\DTO2Variant2Enum::class];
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
