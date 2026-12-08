<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;

final class OptionsPaytoDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PaytoDTOVariant1DTO::class, \StripeSDK\Enums\PaytoDTOVariant2Enum::class];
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
