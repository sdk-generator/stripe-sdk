<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCardOption1Installments extends DTO
{
    public bool $enabled;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCardOption1InstallmentsPlanOption1 $plan;
}
