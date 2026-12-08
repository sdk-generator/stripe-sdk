<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Authorizations\ByAuthorization\Approve\Post;

final class ApproveMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ApproveMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ApproveMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
