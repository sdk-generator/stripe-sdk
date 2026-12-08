<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem\Post;

final class ByInvoiceitemMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByInvoiceitemMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ByInvoiceitemMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
