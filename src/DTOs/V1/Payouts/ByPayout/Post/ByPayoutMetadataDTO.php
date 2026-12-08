<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Payouts\ByPayout\Post;

final class ByPayoutMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByPayoutMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByPayoutMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
