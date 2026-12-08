<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

final class MandateDataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\MandateDataDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\MandateDataDTO2Variant2\DTO2Variant2Enum::class, \StripeSDK\DTOs\DTO2Variant3DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'customer_acceptance',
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
        [
            'json' => [
                'object',
            ],
            'required' => [
                'customer_acceptance',
            ],
        ],
    ];
}
