<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer extends DTO
{
    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransferEuBankTransfer $eu_bank_transfer;

    public string $type;
}
