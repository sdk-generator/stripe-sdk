<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\PaymentMethodData;

final class DataCardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DataCardDTOVariant1\CardDTOVariant1DTO::class, \StripeSDK\DTOs\DataCardDTOVariant2\CardDTOVariant2DTO::class];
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
