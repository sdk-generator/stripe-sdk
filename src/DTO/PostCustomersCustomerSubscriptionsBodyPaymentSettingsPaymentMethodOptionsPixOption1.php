<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsPixOption1 extends DTO
{
    public int $expires_after_seconds;

    public PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsPixOption1MandateOptions $mandate_options;
}
