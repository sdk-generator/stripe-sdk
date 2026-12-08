<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CompanyDetailsDTO9Variant1;

final class RegisteredAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RegisteredAddressDTO9Variant1\DTO9Variant1DTO::class, \StripeSDK\Enums\RegisteredAddressDTO9Variant2\DTO9Variant2Enum::class];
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
