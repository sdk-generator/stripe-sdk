<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

final class PersonDobDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\PersonDobDTOVariant1\DobDTOVariant1DTO::class, \StripeSDK\Enums\PersonDobDTOVariant2\DobDTOVariant2Enum::class];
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
