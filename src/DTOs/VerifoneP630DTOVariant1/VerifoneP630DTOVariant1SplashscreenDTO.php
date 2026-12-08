<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\VerifoneP630DTOVariant1;

final class VerifoneP630DTOVariant1SplashscreenDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\VerifoneP630DTOVariant1SplashscreenDTOVariant2\SplashscreenDTOVariant2Enum::class];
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
