<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post;

final class ReportPaymentAttemptInformationalMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ReportPaymentAttemptInformationalMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ReportPaymentAttemptInformationalMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
