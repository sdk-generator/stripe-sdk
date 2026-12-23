<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsFiltersAccountSubcategories;

final class Filters extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsFiltersAccountSubcategories $account_subcategories;
}
