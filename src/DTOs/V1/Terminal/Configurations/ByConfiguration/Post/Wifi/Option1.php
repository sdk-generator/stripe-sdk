<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\Option1\{
    EnterpriseEapPeap, EnterpriseEapTls, PersonalPsk
};
use \StripeSDK\Enums\TerminalConfigurationConfigurationResourceWifiConfigType;

final class Option1 extends DTO
{
    public EnterpriseEapPeap $enterprise_eap_peap;

    public EnterpriseEapTls $enterprise_eap_tls;

    public PersonalPsk $personal_psk;

    #[Required]
    public TerminalConfigurationConfigurationResourceWifiConfigType $type;
}
