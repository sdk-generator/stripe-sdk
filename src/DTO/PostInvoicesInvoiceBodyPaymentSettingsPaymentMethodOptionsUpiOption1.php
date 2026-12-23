<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUpiOption1 extends DTO
{
    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUpiOption1MandateOptions $mandate_options;
}
