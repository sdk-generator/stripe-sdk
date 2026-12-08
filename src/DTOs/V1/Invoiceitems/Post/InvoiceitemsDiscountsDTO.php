<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems\Post;

final class InvoiceitemsDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\InvoiceitemsDiscountsDTOVariant1Array\DiscountsDTOVariant1Collection::class, \StripeSDK\Enums\InvoiceitemsDiscountsDTOVariant2\DiscountsDTOVariant2Enum::class];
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
