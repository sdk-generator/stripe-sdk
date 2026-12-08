<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById\Post;

final class ByIdMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByIdMetadataDTO9Variant1Map\DTO9Variant1Map::class, \StripeSDK\Enums\ByIdMetadataDTO9Variant2\DTO9Variant2Enum::class];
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
