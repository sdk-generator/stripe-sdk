<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData;

final class RenderingOptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\RenderingOptionsDTO5Variant1\DTO5Variant1DTO::class, \StripeSDK\Enums\RenderingOptionsDTO5Variant2\DTO5Variant2Enum::class];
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
