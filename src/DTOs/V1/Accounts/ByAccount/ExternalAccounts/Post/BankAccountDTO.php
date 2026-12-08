<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post;

final class BankAccountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DTO6Variant1DTO::class, 'string'];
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
                'account_type' => [
                    'checking',
                    'futsu',
                    'savings',
                    'toza',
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
