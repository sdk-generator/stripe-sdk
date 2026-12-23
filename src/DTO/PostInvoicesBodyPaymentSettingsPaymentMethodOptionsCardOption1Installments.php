<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCardOption1Installments extends DTO
{
    public bool $enabled;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCardOption1InstallmentsPlanOption1 $plan;
}
