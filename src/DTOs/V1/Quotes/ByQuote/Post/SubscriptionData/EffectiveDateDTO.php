<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData;

final class EffectiveDateDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Enums\EffectiveDateDTOVariant1Enum::class, 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 5000,
                'enum' => [
                    'current_period_end',
                ],
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
