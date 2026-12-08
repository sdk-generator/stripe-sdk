<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post;

final class QuotesDescriptionDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\QuotesDescriptionDTOVariant2\DescriptionDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 500,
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
