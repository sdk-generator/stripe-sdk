<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post;

final class ByDisputeMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByDisputeMetadataDTO2Variant1Map\DTO2Variant1Map::class, \StripeSDK\Enums\ByDisputeMetadataDTO2Variant2\DTO2Variant2Enum::class];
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
