<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post;

final class FeePercentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['float', \StripeSDK\Enums\PercentDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'number',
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
