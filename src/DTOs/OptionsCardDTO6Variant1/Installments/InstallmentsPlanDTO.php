<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO6Variant1\Installments;

final class InstallmentsPlanDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InstallmentsPlanDTO4Variant1\DTO4Variant1DTO::class, \StripeSDK\Enums\InstallmentsPlanDTO4Variant2\DTO4Variant2Enum::class];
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
