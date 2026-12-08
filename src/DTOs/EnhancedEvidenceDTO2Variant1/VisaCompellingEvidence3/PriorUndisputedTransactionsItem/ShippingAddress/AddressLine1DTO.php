<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\ShippingAddress;

final class AddressLine1DTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\AddressLine1DTO4Variant2\DTO4Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
