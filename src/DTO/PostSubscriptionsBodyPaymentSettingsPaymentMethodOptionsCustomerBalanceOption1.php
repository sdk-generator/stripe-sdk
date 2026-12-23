<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 extends DTO
{
    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer $bank_transfer;

    public string $funding_type;
}
