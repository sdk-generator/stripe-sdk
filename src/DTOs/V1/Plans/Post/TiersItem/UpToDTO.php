<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Plans\Post\TiersItem;

final class UpToDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\UpToDTOVariant1Enum::class, 'int'];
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
