<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type81;

final class PostTerminalConfigurationsBodyWifiOption1 extends DTO
{
    public PostTerminalConfigurationsBodyWifiOption1EnterpriseEapPeap $enterprise_eap_peap;

    public PostTerminalConfigurationsBodyWifiOption1EnterpriseEapTls $enterprise_eap_tls;

    public PostTerminalConfigurationsBodyWifiOption1PersonalPsk $personal_psk;

    #[Required]
    public Type81 $type;
}
