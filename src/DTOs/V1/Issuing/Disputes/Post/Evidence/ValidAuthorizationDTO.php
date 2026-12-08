<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence;

final class ValidAuthorizationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AuthorizationDTOVariant1DTO::class, \StripeSDK\Enums\AuthorizationDTOVariant2Enum::class];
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
