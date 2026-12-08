<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SepaDebit\MandateOptions;

final class ReferencePrefixDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ReferencePrefixDTO14Variant2\DTO14Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 12,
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
