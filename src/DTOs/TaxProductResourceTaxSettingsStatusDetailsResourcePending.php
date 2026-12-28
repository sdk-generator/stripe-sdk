<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class TaxProductResourceTaxSettingsStatusDetailsResourcePending extends DTO
{
    public ?Strings $missing_fields;
}
