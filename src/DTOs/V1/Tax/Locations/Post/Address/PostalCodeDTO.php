<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Locations\Post\Address;

final class PostalCodeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\PostalCodeDTO17Variant2\DTO17Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
