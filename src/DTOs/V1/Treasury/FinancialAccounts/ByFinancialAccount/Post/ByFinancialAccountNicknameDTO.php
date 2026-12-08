<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post;

final class ByFinancialAccountNicknameDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ByFinancialAccountNicknameDTOVariant2\NicknameDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
