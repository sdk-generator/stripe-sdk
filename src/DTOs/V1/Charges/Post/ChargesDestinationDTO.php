<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\Post;

final class ChargesDestinationDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DestinationDTOVariant1DTO::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'account',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
    ];
}
