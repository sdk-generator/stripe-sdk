<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ReconciliationMode2;

final class PostCustomersCustomerCashBalanceBodySettings extends DTO
{
    public ReconciliationMode2 $reconciliation_mode;
}
