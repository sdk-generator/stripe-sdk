<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions;

final class PaymentSettings extends DTO
{
    public string $default_mandate;

    public PaymentMethodOptions $payment_method_options;

    public PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;
}
