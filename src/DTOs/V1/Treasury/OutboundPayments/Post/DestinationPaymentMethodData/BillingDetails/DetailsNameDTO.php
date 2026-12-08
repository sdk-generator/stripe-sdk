<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetails;

final class DetailsNameDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\DetailsNameDTO10Variant2\DTO10Variant2Enum::class];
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
