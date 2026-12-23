<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 extends DTO
{
    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer $bank_transfer;

    public string $funding_type;
}
