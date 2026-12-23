<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories;

final class Filters extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories $account_subcategories;
}
