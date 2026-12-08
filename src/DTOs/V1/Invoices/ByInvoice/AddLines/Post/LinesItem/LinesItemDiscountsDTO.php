<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\LinesItem;

final class LinesItemDiscountsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\LinesItemDiscountsDTOVariant1Array\DiscountsDTOVariant1Collection::class, \StripeSDK\Enums\LinesItemDiscountsDTOVariant2\DiscountsDTOVariant2Enum::class];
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
