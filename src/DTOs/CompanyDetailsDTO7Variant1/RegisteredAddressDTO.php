<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CompanyDetailsDTO7Variant1;

final class RegisteredAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RegisteredAddressDTO7Variant1\DTO7Variant1DTO::class, \StripeSDK\Enums\RegisteredAddressDTO7Variant2\DTO7Variant2Enum::class];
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
