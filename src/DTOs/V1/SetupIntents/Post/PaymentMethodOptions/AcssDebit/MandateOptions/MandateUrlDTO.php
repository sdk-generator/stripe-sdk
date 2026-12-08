<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\AcssDebit\MandateOptions;

final class MandateUrlDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\MandateUrlDTO5Variant2\DTO5Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
