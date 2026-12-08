<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\Payto\MandateOptions;

final class StartDateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\StartDateDTO4Variant2\DTO4Variant2Enum::class];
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
