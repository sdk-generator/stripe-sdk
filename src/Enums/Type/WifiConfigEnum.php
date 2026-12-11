<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Security type of the WiFi network. The hash with the corresponding name contains the credentials for this security type.
 *
 * Used by:
 * - terminal_configuration_configuration_resource_wifi_config.Type
 * - V1.Terminal.Configurations.Post.Wifi.Type
 * - V1.Terminal.Configurations.ByConfiguration.Post.Wifi.Type
 */
enum WifiConfigEnum: string
{
    case EnterpriseEapPeap = 'enterprise_eap_peap';
    case EnterpriseEapTls = 'enterprise_eap_tls';
    case PersonalPsk = 'personal_psk';
}
