<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

final class DefaultSourceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \StripeSDK\Enums\DefaultSourceDTO5Variant2\DTO5Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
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
