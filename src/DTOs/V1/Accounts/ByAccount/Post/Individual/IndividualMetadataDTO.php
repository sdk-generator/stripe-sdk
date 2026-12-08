<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual;

final class IndividualMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO2Variant1Map::class, \StripeSDK\Enums\IndividualMetadataDTO2Variant2\DTO2Variant2Enum::class];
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
