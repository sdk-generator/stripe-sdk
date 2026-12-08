<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post;

final class ByItemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ByItemDiscountsDTOVariant1Array\DiscountsDTOVariant1Collection::class, \StripeSDK\Enums\ByItemDiscountsDTOVariant2\DiscountsDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
