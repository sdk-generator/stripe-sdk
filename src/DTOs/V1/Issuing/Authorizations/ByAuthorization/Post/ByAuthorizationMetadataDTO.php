<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Authorizations\ByAuthorization\Post;

final class ByAuthorizationMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByAuthorizationMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByAuthorizationMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
