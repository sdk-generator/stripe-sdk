<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO7Variant1\Installments;

final class InstallmentsPlanDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InstallmentsPlanDTO5Variant1\DTO5Variant1DTO::class, \StripeSDK\Enums\InstallmentsPlanDTO5Variant2\DTO5Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'interval' => [
                    'month',
                ],
                'type' => [
                    'bonus',
                    'fixed_count',
                    'revolving',
                ],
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
