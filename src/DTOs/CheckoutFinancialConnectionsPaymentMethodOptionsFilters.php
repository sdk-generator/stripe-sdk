<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CheckoutFinancialConnectionsPaymentMethodOptionsFilters\AccountSubcategories;

final class CheckoutFinancialConnectionsPaymentMethodOptionsFilters extends DTO
{
    public AccountSubcategories $account_subcategories;
}
