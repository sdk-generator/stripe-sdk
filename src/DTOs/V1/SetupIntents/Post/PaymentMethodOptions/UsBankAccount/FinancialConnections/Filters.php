<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories;

final class Filters extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories $account_subcategories;
}
