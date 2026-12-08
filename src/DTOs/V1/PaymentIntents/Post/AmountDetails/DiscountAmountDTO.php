<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails;

final class DiscountAmountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\DiscountAmountDTOVariant2\AmountDTOVariant2Enum::class];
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
