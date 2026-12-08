<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ReportPayment\Post;

final class ReportPaymentMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ReportPaymentMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ReportPaymentMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
