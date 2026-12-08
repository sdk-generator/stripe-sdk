<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PauseSchedulesDTOVariant1Item;

final class PauseSchedulesDTOVariant1ItemResumeDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ResumeDTOVariant1DTO::class, \StripeSDK\Enums\ResumeDTOVariant2Enum::class];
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
