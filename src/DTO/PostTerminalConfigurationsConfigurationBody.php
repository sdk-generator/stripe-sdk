<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalConfigurationsConfigurationBody extends DTO
{
    public string|PostTerminalConfigurationsConfigurationBodyBbposWisepad3Option1 $bbpos_wisepad3;

    public string|PostTerminalConfigurationsConfigurationBodyBbposWiseposEOption1 $bbpos_wisepos_e;

    public string|PostTerminalConfigurationsConfigurationBodyCellularOption1 $cellular;

    public StringMap $expand;

    #[Length(max: 100)]
    public string $name;

    public string|PostTerminalConfigurationsConfigurationBodyOfflineOption1 $offline;

    public string|PostTerminalConfigurationsConfigurationBodyRebootWindowOption1 $reboot_window;

    public string|PostTerminalConfigurationsConfigurationBodyStripeS700Option1 $stripe_s700;

    public string|PostTerminalConfigurationsConfigurationBodyStripeS710Option1 $stripe_s710;

    public string|PostTerminalConfigurationsConfigurationBodyTippingOption1 $tipping;

    public string|PostTerminalConfigurationsConfigurationBodyVerifoneM425Option1 $verifone_m425;

    public string|PostTerminalConfigurationsConfigurationBodyVerifoneP400Option1 $verifone_p400;

    public string|PostTerminalConfigurationsConfigurationBodyVerifoneP630Option1 $verifone_p630;

    public string|PostTerminalConfigurationsConfigurationBodyVerifoneUx700Option1 $verifone_ux700;

    public string|PostTerminalConfigurationsConfigurationBodyVerifoneV660pOption1 $verifone_v660p;

    public string|PostTerminalConfigurationsConfigurationBodyWifiOption1 $wifi;
}
