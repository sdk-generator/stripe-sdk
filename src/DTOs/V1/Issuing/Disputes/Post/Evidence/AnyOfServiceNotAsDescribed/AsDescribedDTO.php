<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\AnyOfServiceNotAsDescribed;

final class AsDescribedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\AsDescribedDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\AsDescribedDTO2Variant2\DTO2Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
