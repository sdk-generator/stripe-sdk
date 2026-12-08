<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post\InvoiceSettings;

final class CustomFieldsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\CustomFieldsDTO2Variant1Array\DTO2Variant1Collection::class, \StripeSDK\Enums\CustomFieldsDTO2Variant2\DTO2Variant2Enum::class];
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
