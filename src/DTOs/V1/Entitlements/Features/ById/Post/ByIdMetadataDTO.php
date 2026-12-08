<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Entitlements\Features\ById\Post;

final class ByIdMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO7Variant1Map::class, \StripeSDK\Enums\ByIdMetadataDTO7Variant2\DTO7Variant2Enum::class];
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
