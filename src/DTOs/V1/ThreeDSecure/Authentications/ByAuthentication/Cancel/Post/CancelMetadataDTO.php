<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\ByAuthentication\Cancel\Post;

final class CancelMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CancelMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\CancelMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
