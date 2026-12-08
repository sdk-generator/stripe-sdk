<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\VerifoneUx700DTOVariant1;

final class VerifoneUx700DTOVariant1SplashscreenDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\VerifoneUx700DTOVariant1SplashscreenDTOVariant2\SplashscreenDTOVariant2Enum::class];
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
