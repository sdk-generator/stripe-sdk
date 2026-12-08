<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post;

final class ByIntentShippingDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByIntentShippingDTOVariant1\ShippingDTOVariant1DTO::class, \StripeSDK\Enums\ByIntentShippingDTOVariant2\ShippingDTOVariant2Enum::class];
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
