<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceCanceledDTOVariant1;

final class PolicyProvidedDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['bool', \StripeSDK\Enums\ProvidedDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'boolean',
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
