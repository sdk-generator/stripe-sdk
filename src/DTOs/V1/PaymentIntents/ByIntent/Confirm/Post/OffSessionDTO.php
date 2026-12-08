<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

final class OffSessionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['bool', \StripeSDK\Enums\OffSessionDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'boolean',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'one_off',
                    'recurring',
                ],
            ],
        ],
    ];
}
