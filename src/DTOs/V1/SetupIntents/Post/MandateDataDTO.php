<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post;

final class MandateDataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\MandateDataDTO3Variant1\DTO3Variant1DTO::class, \StripeSDK\Enums\MandateDataDTO3Variant2\DTO3Variant2Enum::class];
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
