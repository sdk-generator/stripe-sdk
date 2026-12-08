<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;

final class OptionsPaytoDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsPaytoDTO8Variant1\DTO8Variant1DTO::class, \StripeSDK\Enums\OptionsPaytoDTO8Variant2\DTO8Variant2Enum::class];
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
