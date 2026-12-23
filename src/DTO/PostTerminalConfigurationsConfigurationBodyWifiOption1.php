<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type81;

final class PostTerminalConfigurationsConfigurationBodyWifiOption1 extends DTO
{
    public PostTerminalConfigurationsConfigurationBodyWifiOption1EnterpriseEapPeap $enterprise_eap_peap;

    public PostTerminalConfigurationsConfigurationBodyWifiOption1EnterpriseEapTls $enterprise_eap_tls;

    public PostTerminalConfigurationsConfigurationBodyWifiOption1PersonalPsk $personal_psk;

    #[Required]
    public Type81 $type;
}
