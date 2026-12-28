<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class TaxProductResourceTaxSettingsStatusDetails extends DTO
{
    public stdClass $active;

    public TaxProductResourceTaxSettingsStatusDetailsResourcePending $pending;
}
