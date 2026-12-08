<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceOtherDTOVariant1;

final class EvidenceOtherDTOVariant1ExplanationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\EvidenceOtherDTOVariant1ExplanationDTOVariant2\ExplanationDTOVariant2Enum::class];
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
