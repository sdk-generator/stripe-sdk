<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction\Post;

final class ByTransactionMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByTransactionMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByTransactionMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
