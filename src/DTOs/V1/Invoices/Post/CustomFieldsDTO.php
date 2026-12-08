<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

final class CustomFieldsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\DTO6Variant1Collection::class, \StripeSDK\Enums\CustomFieldsDTO6Variant2\DTO6Variant2Enum::class];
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
