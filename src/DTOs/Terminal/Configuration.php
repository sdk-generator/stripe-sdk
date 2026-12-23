<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Terminal;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    TerminalConfigurationConfigurationResourceCellularConfig,
    TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig,
    TerminalConfigurationConfigurationResourceOfflineConfig, TerminalConfigurationConfigurationResourceRebootWindow,
    TerminalConfigurationConfigurationResourceTipping, TerminalConfigurationConfigurationResourceWifiConfig
};

final class Configuration extends DTO
{
    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $bbpos_wisepad3;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $bbpos_wisepos_e;

    public TerminalConfigurationConfigurationResourceCellularConfig $cellular;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?bool $is_account_default;

    #[Required]
    public bool $livemode;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'terminal.configuration';

    public TerminalConfigurationConfigurationResourceOfflineConfig $offline;

    public TerminalConfigurationConfigurationResourceRebootWindow $reboot_window;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $stripe_s700;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $stripe_s710;

    public TerminalConfigurationConfigurationResourceTipping $tipping;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $verifone_m425;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $verifone_p400;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $verifone_p630;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $verifone_ux700;

    public TerminalConfigurationConfigurationResourceDeviceTypeSpecificConfig $verifone_v660p;

    public TerminalConfigurationConfigurationResourceWifiConfig $wifi;
}
