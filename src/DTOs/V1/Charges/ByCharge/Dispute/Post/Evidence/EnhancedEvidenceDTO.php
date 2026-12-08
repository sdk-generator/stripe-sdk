<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence;

final class EnhancedEvidenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\EvidenceDTOVariant1DTO::class, \StripeSDK\Enums\EvidenceDTOVariant2Enum::class];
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
