<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem\Post;

final class ByInvoiceitemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\ByInvoiceitemDiscountsDTOVariant1Array\DiscountsDTOVariant1Collection::class, \StripeSDK\Enums\ByInvoiceitemDiscountsDTOVariant2\DiscountsDTOVariant2Enum::class];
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
