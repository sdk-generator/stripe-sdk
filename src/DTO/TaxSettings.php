<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status39;

final class TaxSettings extends DTO
{
    #[Required]
    public TaxProductResourceTaxSettingsDefaults $defaults;

    public ?TaxProductResourceTaxSettingsHeadOffice $head_office;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'tax.settings';

    #[Required]
    public Status39 $status;

    #[Required]
    public TaxProductResourceTaxSettingsStatusDetails $status_details;
}
