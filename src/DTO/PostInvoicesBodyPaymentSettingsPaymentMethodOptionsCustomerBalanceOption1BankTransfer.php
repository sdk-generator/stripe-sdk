<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer extends DTO
{
    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransferEuBankTransfer $eu_bank_transfer;

    public string $type;
}
