<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\ByPrice\Post;

final class CurrencyOptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsDTOVariant1Map::class, \StripeSDK\Enums\CurrencyOptionsDTOVariant2\OptionsDTOVariant2Enum::class];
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
