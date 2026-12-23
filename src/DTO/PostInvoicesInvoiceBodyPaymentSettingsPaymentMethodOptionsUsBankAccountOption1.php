<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 extends DTO
{
    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnections $financial_connections;

    public VerificationMethod $verification_method;
}
