<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

final class AccountsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AccountsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\AccountsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
