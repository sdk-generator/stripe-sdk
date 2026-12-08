<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\Options;

final class OptionsDocumentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\OptionsDocumentDTO2Variant1\DTO2Variant1DTO::class, \StripeSDK\Enums\OptionsDocumentDTO2Variant2\DTO2Variant2Enum::class];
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
