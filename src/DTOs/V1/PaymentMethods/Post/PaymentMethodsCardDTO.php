<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

final class PaymentMethodsCardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PaymentMethodsCardDTOVariant1\CardDTOVariant1DTO::class, \StripeSDK\DTOs\CardDTOVariant2DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'exp_month',
                'exp_year',
                'number',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'token',
            ],
        ],
    ];
}
