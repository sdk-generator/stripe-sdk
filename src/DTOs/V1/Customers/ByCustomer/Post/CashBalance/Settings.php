<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post\CashBalance;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ReconciliationMode2;

final class Settings extends DTO
{
    public ReconciliationMode2 $reconciliation_mode;
}
