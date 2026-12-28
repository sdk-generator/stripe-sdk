<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post\CashBalance;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Post\CashBalance\SettingsReconciliationMode;

final class Settings extends DTO
{
    public SettingsReconciliationMode $reconciliation_mode;
}
