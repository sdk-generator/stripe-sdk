<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceCanceledDTO2Variant1;

final class AdditionalDocumentationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\AdditionalDocumentationDTO17Variant2\DTO17Variant2Enum::class];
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
