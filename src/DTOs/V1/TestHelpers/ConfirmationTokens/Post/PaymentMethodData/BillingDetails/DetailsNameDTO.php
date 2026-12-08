<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\BillingDetails;

final class DetailsNameDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\DetailsNameDTO9Variant2\DTO9Variant2Enum::class];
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
