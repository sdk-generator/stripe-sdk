<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Sources\Post;

final class BankAccountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BankAccountDTO10Variant1\DTO10Variant1DTO::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'account_number',
                'country',
            ],
            'enum' => [
                'account_holder_type' => [
                    'company',
                    'individual',
                ],
                'object' => [
                    'bank_account',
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
