<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkAccountSessions\Post\Limits;

final class LimitsAccountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\LimitsAccountsDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
