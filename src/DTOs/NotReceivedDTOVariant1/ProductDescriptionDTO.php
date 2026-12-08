<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\NotReceivedDTOVariant1;

final class ProductDescriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ProductDescriptionDTO6Variant2\DTO6Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 2500,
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
