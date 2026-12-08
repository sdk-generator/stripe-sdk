<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById\Post;

final class TaxDetailsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\TaxDetailsDTOVariant1\DetailsDTOVariant1DTO::class, \StripeSDK\Enums\TaxDetailsDTOVariant2\DetailsDTOVariant2Enum::class];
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
