<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceFraudulentDTOVariant1;

final class AdditionalDocumentationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\AdditionalDocumentationDTO11Variant2\DTO11Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
