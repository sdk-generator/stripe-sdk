<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence;

final class EvidenceOtherDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OtherDTOVariant1DTO::class, \StripeSDK\Enums\OtherDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'product_type' => [
                    '',
                    'merchandise',
                    'service',
                ],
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
