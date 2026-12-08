<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CompanyDetailsDTO5Variant1;

final class RegisteredAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RegisteredAddressDTO5Variant1\DTO5Variant1DTO::class, \StripeSDK\Enums\RegisteredAddressDTO5Variant2\DTO5Variant2Enum::class];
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
