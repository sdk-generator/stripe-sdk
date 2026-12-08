<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Refunds\Post;

final class RefundsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RefundsMetadataDTO2Variant1Map\DTO2Variant1Map::class, \StripeSDK\Enums\RefundsMetadataDTO2Variant2\DTO2Variant2Enum::class];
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
