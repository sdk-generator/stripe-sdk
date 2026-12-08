<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AsDescribedDTO3Variant1;

final class AsDescribedDTO3Variant1ExplanationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\AsDescribedDTO3Variant1ExplanationDTOVariant2\ExplanationDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 2500,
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
