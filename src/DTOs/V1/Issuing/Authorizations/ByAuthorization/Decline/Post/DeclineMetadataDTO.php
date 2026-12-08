<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Authorizations\ByAuthorization\Decline\Post;

final class DeclineMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DeclineMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\DeclineMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
