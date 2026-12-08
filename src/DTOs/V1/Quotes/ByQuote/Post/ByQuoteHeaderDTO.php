<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post;

final class ByQuoteHeaderDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ByQuoteHeaderDTOVariant2\HeaderDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 50,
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
