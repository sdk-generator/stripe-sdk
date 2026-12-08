<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\Post;

final class CouponsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CouponsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\CouponsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
