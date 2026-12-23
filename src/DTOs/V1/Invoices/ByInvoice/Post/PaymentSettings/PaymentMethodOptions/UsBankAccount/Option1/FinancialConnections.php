<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;
}
