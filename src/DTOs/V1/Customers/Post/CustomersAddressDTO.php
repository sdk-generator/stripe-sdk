<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post;

final class CustomersAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CustomersAddressDTOVariant1\AddressDTOVariant1DTO::class, \StripeSDK\Enums\CustomersAddressDTOVariant2\AddressDTOVariant2Enum::class];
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
