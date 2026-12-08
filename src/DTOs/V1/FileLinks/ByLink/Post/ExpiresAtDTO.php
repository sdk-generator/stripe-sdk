<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FileLinks\ByLink\Post;

final class ExpiresAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\ExpiresAtDTO2Variant1\DTO2Variant1Enum::class, 'int', \StripeSDK\Enums\ExpiresAtDTO2Variant3\DTO2Variant3Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'now',
                ],
            ],
        ],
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
