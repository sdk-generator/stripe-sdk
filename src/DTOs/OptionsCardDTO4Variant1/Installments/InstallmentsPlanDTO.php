<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO4Variant1\Installments;

final class InstallmentsPlanDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InstallmentsPlanDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\InstallmentsPlanDTO2Variant2\DTO2Variant2Enum::class];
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
