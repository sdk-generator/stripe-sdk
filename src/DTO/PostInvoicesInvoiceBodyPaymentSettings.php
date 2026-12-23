<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes;

final class PostInvoicesInvoiceBodyPaymentSettings extends DTO
{
    public string $default_mandate;

    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptions $payment_method_options;

    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;
}
