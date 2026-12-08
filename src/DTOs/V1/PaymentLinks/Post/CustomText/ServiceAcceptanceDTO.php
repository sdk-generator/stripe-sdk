<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\CustomText;

final class ServiceAcceptanceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ServiceAcceptanceDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\ServiceAcceptanceDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message',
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
