<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ReconciliationMode;

final class CustomerBalanceCustomerBalanceSettings extends DTO
{
    #[Required]
    public ReconciliationMode $reconciliation_mode;

    #[Required]
    public bool $using_merchant_default;
}
