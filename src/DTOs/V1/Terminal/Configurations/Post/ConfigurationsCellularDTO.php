<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

final class ConfigurationsCellularDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CellularDTOVariant1DTO::class, \StripeSDK\Enums\CellularDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'enabled',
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
