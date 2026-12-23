<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalance\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\CashBalance\Post\SettingsReconciliationMode;

final class Settings extends DTO
{
    public SettingsReconciliationMode $reconciliation_mode;
}
