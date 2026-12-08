<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account\Individual;

final class NameAliasesDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\AliasesDTOVariant1Collection::class, \StripeSDK\Enums\NameAliasesDTO7Variant2\DTO7Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
