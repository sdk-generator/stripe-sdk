<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ByConfigurationWifiDTOVariant1;

/**
 * wifi
 */
final class WifiDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\ByConfigurationWifiDTOVariant1\EapPeapDTO $enterprise_eap_peap;
    public \StripeSDK\DTOs\ByConfigurationWifiDTOVariant1\EapTlsDTO $enterprise_eap_tls;
    public \StripeSDK\DTOs\ByConfigurationWifiDTOVariant1\PersonalPskDTO $personal_psk;
    public \StripeSDK\Enums\ByConfigurationWifiDTOVariant1\ByConfigurationWifiDTOVariant1TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\ByConfigurationWifiDTOVariant1\ByConfigurationWifiDTOVariant1TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
