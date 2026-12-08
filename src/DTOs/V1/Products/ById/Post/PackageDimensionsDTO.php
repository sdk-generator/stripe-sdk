<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById\Post;

final class PackageDimensionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DimensionsDTOVariant1DTO::class, \StripeSDK\Enums\DimensionsDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'height',
                'length',
                'weight',
                'width',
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
