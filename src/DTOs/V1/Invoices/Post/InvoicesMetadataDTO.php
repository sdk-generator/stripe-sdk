<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

final class InvoicesMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InvoicesMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\InvoicesMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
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
