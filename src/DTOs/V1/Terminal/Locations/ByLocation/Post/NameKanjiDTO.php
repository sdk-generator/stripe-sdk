<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post;

final class NameKanjiDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\NameKanjiDTOVariant2\KanjiDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 1000,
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
