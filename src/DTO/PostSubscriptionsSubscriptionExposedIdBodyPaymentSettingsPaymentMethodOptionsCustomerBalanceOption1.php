<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1BankTransfer $bank_transfer;

    public string $funding_type;
}
