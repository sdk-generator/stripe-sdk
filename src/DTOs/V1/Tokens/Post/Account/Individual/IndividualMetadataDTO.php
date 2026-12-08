<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account\Individual;

final class IndividualMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\IndividualMetadataDTO3Variant1Map\DTO3Variant1Map::class, \StripeSDK\Enums\IndividualMetadataDTO3Variant2\DTO3Variant2Enum::class];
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
