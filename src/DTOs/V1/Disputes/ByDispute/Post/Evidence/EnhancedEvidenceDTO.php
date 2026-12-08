<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Disputes\ByDispute\Post\Evidence;

final class EnhancedEvidenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\EnhancedEvidenceDTO2Variant2\DTO2Variant2Enum::class];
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
