<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsPaytoOption1 extends DTO
{
    public PostInvoicesBodyPaymentSettingsPaymentMethodOptionsPaytoOption1MandateOptions $mandate_options;
}
