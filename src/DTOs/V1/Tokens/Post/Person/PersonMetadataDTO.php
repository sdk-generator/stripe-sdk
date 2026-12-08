<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

final class PersonMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PersonMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\PersonMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
