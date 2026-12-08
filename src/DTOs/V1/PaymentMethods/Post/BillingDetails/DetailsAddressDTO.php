<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post\BillingDetails;

final class DetailsAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DetailsAddressDTO5Variant1\DTO5Variant1DTO::class, \StripeSDK\Enums\DetailsAddressDTO5Variant2\DTO5Variant2Enum::class];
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
