<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceCanceledDTOVariant1;

final class CanceledAtDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', \StripeSDK\Enums\CanceledAtDTOVariant2\AtDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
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
