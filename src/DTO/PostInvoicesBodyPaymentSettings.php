<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesBodyPaymentSettingsPaymentMethodTypes;

final class PostInvoicesBodyPaymentSettings extends DTO
{
    public string $default_mandate;

    public PostInvoicesBodyPaymentSettingsPaymentMethodOptions $payment_method_options;

    public PostInvoicesBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;
}
