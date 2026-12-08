<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentIntentData;

final class DataDescriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\DataDescriptionDTOVariant2\DescriptionDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 1000,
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
