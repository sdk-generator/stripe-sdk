<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\ByCoupon\Post;

final class ByCouponMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByCouponMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByCouponMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
