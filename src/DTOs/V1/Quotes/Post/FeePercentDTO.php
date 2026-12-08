<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post;

final class FeePercentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['float', \StripeSDK\Enums\FeePercentDTO4Variant2\DTO4Variant2Enum::class];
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
