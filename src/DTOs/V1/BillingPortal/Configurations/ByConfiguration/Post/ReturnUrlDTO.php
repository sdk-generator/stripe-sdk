<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

final class ReturnUrlDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\ReturnUrlDTO2Variant2\DTO2Variant2Enum::class];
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
