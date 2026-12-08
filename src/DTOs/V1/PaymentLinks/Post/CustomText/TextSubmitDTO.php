<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\CustomText;

final class TextSubmitDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\TextSubmitDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\TextSubmitDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message',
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
