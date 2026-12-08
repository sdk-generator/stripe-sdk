<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AsDescribedDTO4Variant1;

final class AsDescribedDTO4Variant1ExplanationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\AsDescribedDTO4Variant1ExplanationDTOVariant2\ExplanationDTOVariant2Enum::class];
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
