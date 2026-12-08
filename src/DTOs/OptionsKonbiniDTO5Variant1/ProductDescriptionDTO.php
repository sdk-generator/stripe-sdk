<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKonbiniDTO5Variant1;

final class ProductDescriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ProductDescriptionDTO11Variant2\DTO11Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 22,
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
