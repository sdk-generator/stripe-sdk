<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;

final class OnBehalfDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\OnBehalfDTO17Variant2\DTO17Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
