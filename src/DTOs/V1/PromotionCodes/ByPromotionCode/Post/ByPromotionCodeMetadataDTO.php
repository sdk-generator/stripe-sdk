<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post;

final class ByPromotionCodeMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByPromotionCodeMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByPromotionCodeMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
