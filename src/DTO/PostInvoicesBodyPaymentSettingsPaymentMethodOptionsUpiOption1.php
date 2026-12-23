<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUpiOption1 extends DTO
{
    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUpiOption1MandateOptions $mandate_options;
}
