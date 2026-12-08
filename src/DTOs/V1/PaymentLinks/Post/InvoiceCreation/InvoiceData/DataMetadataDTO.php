<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData;

final class DataMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DataMetadataDTO6Variant1Map\DTO6Variant1Map::class, \StripeSDK\Enums\DataMetadataDTO6Variant2\DTO6Variant2Enum::class];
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
