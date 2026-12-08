<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Transactions\ByTransaction\Post;

final class ByTransactionMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByTransactionMetadataDTO2Variant1Map\DTO2Variant1Map::class, \StripeSDK\Enums\ByTransactionMetadataDTO2Variant2\DTO2Variant2Enum::class];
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
