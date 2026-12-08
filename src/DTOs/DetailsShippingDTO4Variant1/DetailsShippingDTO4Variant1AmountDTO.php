<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\DetailsShippingDTO4Variant1;

final class DetailsShippingDTO4Variant1AmountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\DetailsShippingDTO4Variant1AmountDTOVariant2\AmountDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
