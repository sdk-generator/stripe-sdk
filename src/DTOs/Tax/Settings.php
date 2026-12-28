<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    TaxProductResourceTaxSettingsDefaults, TaxProductResourceTaxSettingsHeadOffice,
    TaxProductResourceTaxSettingsStatusDetails
};
use \StripeSDK\Enums\Tax\SettingsStatus;

final class Settings extends DTO
{
    #[Required]
    public TaxProductResourceTaxSettingsDefaults $defaults;

    public ?TaxProductResourceTaxSettingsHeadOffice $head_office;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'tax.settings';

    #[Required]
    public SettingsStatus $status;

    #[Required]
    public TaxProductResourceTaxSettingsStatusDetails $status_details;
}
