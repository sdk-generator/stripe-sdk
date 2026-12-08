<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteed\Post;

final class ReportPaymentAttemptGuaranteedMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ReportPaymentAttemptGuaranteedMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ReportPaymentAttemptGuaranteedMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
