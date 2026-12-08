<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post;

final class StripeS710DTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\S710DTOVariant1DTO::class, \StripeSDK\Enums\S710DTOVariant2Enum::class];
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
