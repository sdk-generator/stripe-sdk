<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails;

final class DetailsAddressDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DetailsAddressDTO6Variant1\DTO6Variant1DTO::class, \StripeSDK\Enums\DetailsAddressDTO6Variant2\DTO6Variant2Enum::class];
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
