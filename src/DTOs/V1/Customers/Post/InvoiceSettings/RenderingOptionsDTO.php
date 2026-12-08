<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post\InvoiceSettings;

final class RenderingOptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RenderingOptionsDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\RenderingOptionsDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'amount_tax_display' => [
                    '',
                    'exclude_tax',
                    'include_inclusive_tax',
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
