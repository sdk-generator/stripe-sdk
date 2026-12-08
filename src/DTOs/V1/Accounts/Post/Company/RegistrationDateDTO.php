<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Company;

final class RegistrationDateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DateDTOVariant1DTO::class, \StripeSDK\Enums\DateDTOVariant2Enum::class];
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
