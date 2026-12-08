<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTiming;

final class DaysOverrideDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\OverrideDTOVariant2Enum::class];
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
