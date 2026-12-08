<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post\StripeS700;

final class S700SplashscreenDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\S700SplashscreenDTOVariant2\SplashscreenDTOVariant2Enum::class];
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
