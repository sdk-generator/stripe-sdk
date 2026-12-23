<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer extends DTO
{
    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransferEuBankTransfer $eu_bank_transfer;

    public string $type;
}
