<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\InvoiceSettings;

final class CustomFieldsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\DTO17Variant1Collection::class, \StripeSDK\Enums\CustomFieldsDTO17Variant2\DTO17Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
