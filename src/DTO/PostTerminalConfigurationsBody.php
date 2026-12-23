<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalConfigurationsBody extends DTO
{
    public PostTerminalConfigurationsBodyBbposWisepad3 $bbpos_wisepad3;

    public PostTerminalConfigurationsBodyBbposWiseposE $bbpos_wisepos_e;

    public string|PostTerminalConfigurationsBodyCellularOption1 $cellular;

    public StringMap $expand;

    #[Length(max: 100)]
    public string $name;

    public string|PostTerminalConfigurationsBodyOfflineOption1 $offline;

    public PostTerminalConfigurationsBodyRebootWindow $reboot_window;

    public PostTerminalConfigurationsBodyStripeS700 $stripe_s700;

    public PostTerminalConfigurationsBodyStripeS710 $stripe_s710;

    public string|PostTerminalConfigurationsBodyTippingOption1 $tipping;

    public PostTerminalConfigurationsBodyVerifoneM425 $verifone_m425;

    public PostTerminalConfigurationsBodyVerifoneP400 $verifone_p400;

    public PostTerminalConfigurationsBodyVerifoneP630 $verifone_p630;

    public PostTerminalConfigurationsBodyVerifoneUx700 $verifone_ux700;

    public PostTerminalConfigurationsBodyVerifoneV660p $verifone_v660p;

    public string|PostTerminalConfigurationsBodyWifiOption1 $wifi;
}
