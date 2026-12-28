<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\Filters\AccountSubcategories;

final class Filters extends DTO
{
    public AccountSubcategories $account_subcategories;
}
