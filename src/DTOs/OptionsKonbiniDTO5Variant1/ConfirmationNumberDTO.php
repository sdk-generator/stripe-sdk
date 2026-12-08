<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKonbiniDTO5Variant1;

final class ConfirmationNumberDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ConfirmationNumberDTOVariant2\NumberDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 11,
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
