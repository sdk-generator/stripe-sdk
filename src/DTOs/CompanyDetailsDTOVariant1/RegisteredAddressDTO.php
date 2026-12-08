<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CompanyDetailsDTOVariant1;

final class RegisteredAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RegisteredAddressDTOVariant1\AddressDTOVariant1DTO::class, \StripeSDK\Enums\RegisteredAddressDTOVariant2\AddressDTOVariant2Enum::class];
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
