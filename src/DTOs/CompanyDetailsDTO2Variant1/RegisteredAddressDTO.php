<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CompanyDetailsDTO2Variant1;

final class RegisteredAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RegisteredAddressDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\RegisteredAddressDTO2Variant2\DTO2Variant2Enum::class];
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
