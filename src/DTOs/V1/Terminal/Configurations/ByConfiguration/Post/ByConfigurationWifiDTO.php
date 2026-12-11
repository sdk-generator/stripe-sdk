<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post;

/**
 * wifi
 *
 * Configurations for connecting to a WiFi network.
 */
final class ByConfigurationWifiDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\EapPeapDTO $enterprise_eap_peap;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\EapTlsDTO $enterprise_eap_tls;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\PersonalPskDTO $personal_psk;
    public \StripeSDK\Enums\Type\WifiConfigEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\WifiConfigEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
