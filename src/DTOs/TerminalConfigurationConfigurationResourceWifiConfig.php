<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TerminalConfigurationConfigurationResourceWifiConfigType;

final class TerminalConfigurationConfigurationResourceWifiConfig extends DTO
{
    public TerminalConfigurationConfigurationResourceEnterprisePeapWifi $enterprise_eap_peap;

    public TerminalConfigurationConfigurationResourceEnterpriseTlsWifi $enterprise_eap_tls;

    public TerminalConfigurationConfigurationResourcePersonalPskWifi $personal_psk;

    #[Required]
    public TerminalConfigurationConfigurationResourceWifiConfigType $type;
}
