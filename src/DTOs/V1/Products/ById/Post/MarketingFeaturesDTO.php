<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById\Post;

final class MarketingFeaturesDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\FeaturesDTOVariant1Collection::class, \StripeSDK\Enums\FeaturesDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
