<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData;

final class RenderingOptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RenderingOptionsDTO4Variant1\DTO4Variant1DTO::class, \StripeSDK\Enums\RenderingOptionsDTO4Variant2\DTO4Variant2Enum::class];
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
