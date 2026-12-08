<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\Post;

final class BankAccountsCardDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BankAccountsCardDTOVariant1\CardDTOVariant1DTO::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'exp_month',
                'exp_year',
                'number',
            ],
            'enum' => [
                'object' => [
                    'card',
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
            ],
        ],
    ];
}
