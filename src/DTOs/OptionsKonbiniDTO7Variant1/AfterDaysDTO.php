<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKonbiniDTO7Variant1;

final class AfterDaysDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\AfterDaysDTO3Variant2\DTO3Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
