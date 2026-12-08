<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post;

final class WiseposEDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\WiseposEDTOVariant1DTO::class, \StripeSDK\Enums\WiseposEDTOVariant2Enum::class];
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
