<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Code9, Resolution, Restriction};

final class TreasuryFinancialAccountsResourceTogglesSettingStatusDetails extends DTO
{
    #[Required]
    public Code9 $code;

    public ?Resolution $resolution;

    public Restriction $restriction;
}
