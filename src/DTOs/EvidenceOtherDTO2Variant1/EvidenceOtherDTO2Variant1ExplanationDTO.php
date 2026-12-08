<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceOtherDTO2Variant1;

final class EvidenceOtherDTO2Variant1ExplanationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\EvidenceOtherDTO2Variant1ExplanationDTOVariant2\ExplanationDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 2500,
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
