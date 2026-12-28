<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters\AccountSubcategories;

final class Filters extends DTO
{
    public AccountSubcategories $account_subcategories;
}
