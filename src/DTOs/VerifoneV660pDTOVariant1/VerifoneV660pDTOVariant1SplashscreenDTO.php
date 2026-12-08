<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\VerifoneV660pDTOVariant1;

final class VerifoneV660pDTOVariant1SplashscreenDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\VerifoneV660pDTOVariant1SplashscreenDTOVariant2\SplashscreenDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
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
