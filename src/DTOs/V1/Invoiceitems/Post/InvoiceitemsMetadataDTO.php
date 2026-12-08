<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems\Post;

final class InvoiceitemsMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\InvoiceitemsMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\InvoiceitemsMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
