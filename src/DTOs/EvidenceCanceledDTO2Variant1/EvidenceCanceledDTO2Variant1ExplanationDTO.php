<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceCanceledDTO2Variant1;

final class EvidenceCanceledDTO2Variant1ExplanationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\EvidenceCanceledDTO2Variant1ExplanationDTOVariant2\ExplanationDTOVariant2Enum::class];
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
