<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason;

final class FeedbackOptionsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection::class, \StripeSDK\Enums\FeedbackOptionsDTO3Variant2\DTO3Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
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
