<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Post\CurrencyOptionsValue\TiersItem;

final class UpToDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\UpToDTO2Variant1\DTO2Variant1Enum::class, 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'inf',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
