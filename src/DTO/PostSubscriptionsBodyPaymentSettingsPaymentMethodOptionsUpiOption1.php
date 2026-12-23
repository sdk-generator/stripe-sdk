<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUpiOption1 extends DTO
{
    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUpiOption1MandateOptions $mandate_options;
}
