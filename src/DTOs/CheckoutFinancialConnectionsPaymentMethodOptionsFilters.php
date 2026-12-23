<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories;

final class CheckoutFinancialConnectionsPaymentMethodOptionsFilters extends DTO
{
    public CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories $account_subcategories;
}
