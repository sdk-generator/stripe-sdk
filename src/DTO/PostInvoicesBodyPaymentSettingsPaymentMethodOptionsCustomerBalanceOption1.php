<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 extends DTO
{
    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer $bank_transfer;

    public string $funding_type;
}
