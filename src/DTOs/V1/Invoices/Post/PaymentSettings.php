<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\DTOs\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions;

final class PaymentSettings extends DTO
{
    public string $default_mandate;

    public PaymentMethodOptions $payment_method_options;

    public PostInvoicesBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;
}
