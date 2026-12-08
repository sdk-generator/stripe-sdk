<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence;

final class AsDescribedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DescribedDTOVariant1DTO::class, \StripeSDK\Enums\DescribedDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'return_status' => [
                    '',
                    'merchant_rejected',
                    'successful',
                ],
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
