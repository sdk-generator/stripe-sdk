<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CompanyDetailsDTO6Variant1;

final class RegisteredAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RegisteredAddressDTO6Variant1\DTO6Variant1DTO::class, \StripeSDK\Enums\RegisteredAddressDTO6Variant2\DTO6Variant2Enum::class];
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
