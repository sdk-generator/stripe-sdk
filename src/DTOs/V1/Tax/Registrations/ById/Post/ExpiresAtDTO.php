<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\ById\Post;

final class ExpiresAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\ExpiresAtDTO6Variant1\DTO6Variant1Enum::class, 'int', \StripeSDK\Enums\DTO6Variant3Enum::class];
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
