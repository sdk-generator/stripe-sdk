<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Individual;

final class IndividualMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\MetadataDTOVariant1Map::class, \StripeSDK\Enums\MetadataDTOVariant2Enum::class];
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
