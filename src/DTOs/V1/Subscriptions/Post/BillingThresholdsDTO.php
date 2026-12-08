<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post;

final class BillingThresholdsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BillingThresholdsDTO16Variant1\DTO16Variant1DTO::class, \StripeSDK\Enums\BillingThresholdsDTO16Variant2\DTO16Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
