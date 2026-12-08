<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Individual;

final class IndividualDobDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DobDTOVariant1DTO::class, \StripeSDK\Enums\DobDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'day',
                'month',
                'year',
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
