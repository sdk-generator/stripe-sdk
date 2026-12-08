<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post;

final class CustomersShippingDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ShippingDTOVariant1DTO::class, \StripeSDK\Enums\ShippingDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'address',
                'name',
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
