<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\Post\Mandate;

final class MandateAmountDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\MandateAmountDTOVariant2\AmountDTOVariant2Enum::class];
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
