<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;
}
