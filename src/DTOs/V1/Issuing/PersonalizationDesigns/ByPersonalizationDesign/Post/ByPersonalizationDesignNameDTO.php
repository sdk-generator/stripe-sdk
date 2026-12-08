<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post;

final class ByPersonalizationDesignNameDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ByPersonalizationDesignNameDTOVariant2\NameDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 200,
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
