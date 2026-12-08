<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post;

final class ByConfigurationWifiDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\ByConfigurationWifiDTOVariant1\WifiDTOVariant1DTO::class, \StripeSDK\Enums\ByConfigurationWifiDTOVariant2\WifiDTOVariant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'type',
            ],
            'enum' => [
                'type' => [
                    'enterprise_eap_peap',
                    'enterprise_eap_tls',
                    'personal_psk',
                ],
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
