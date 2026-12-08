<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Relationship;

final class PercentOwnershipDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['float', \StripeSDK\Enums\PercentOwnershipDTO6Variant2\DTO6Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'number',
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
