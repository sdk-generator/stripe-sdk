<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post;

final class ByOrderBeneficiaryDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\BeneficiaryDTOVariant1DTO::class, \StripeSDK\Enums\BeneficiaryDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'public_name',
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
