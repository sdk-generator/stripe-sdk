<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptCanceled\Post;

final class ReportPaymentAttemptCanceledMetadataDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ReportPaymentAttemptCanceledMetadataDTOVariant1Map\MetadataDTOVariant1Map::class, \StripeSDK\Enums\ReportPaymentAttemptCanceledMetadataDTOVariant2\MetadataDTOVariant2Enum::class];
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
