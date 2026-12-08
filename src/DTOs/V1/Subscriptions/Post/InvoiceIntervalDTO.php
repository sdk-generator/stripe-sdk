<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post;

final class InvoiceIntervalDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InvoiceIntervalDTO3Variant1\DTO3Variant1DTO::class, \StripeSDK\Enums\InvoiceIntervalDTO3Variant2\DTO3Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'interval',
            ],
            'enum' => [
                'interval' => [
                    'day',
                    'month',
                    'week',
                    'year',
                ],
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
