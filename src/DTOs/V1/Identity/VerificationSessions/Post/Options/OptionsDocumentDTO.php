<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\Post\Options;

final class OptionsDocumentDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\DocumentDTOVariant1DTO::class, \StripeSDK\Enums\DocumentDTOVariant2Enum::class];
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
