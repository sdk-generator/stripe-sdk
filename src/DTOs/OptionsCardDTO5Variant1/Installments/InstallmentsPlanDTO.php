<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO5Variant1\Installments;

final class InstallmentsPlanDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InstallmentsPlanDTO3Variant1\DTO3Variant1DTO::class, \StripeSDK\Enums\InstallmentsPlanDTO3Variant2\DTO3Variant2Enum::class];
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
