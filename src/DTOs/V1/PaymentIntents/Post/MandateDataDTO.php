<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

final class MandateDataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\MandateDataDTOVariant1\DataDTOVariant1DTO::class, \StripeSDK\Enums\MandateDataDTOVariant2\DataDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'customer_acceptance',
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
