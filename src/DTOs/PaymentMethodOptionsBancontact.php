<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage, InvoicePaymentMethodOptionsBancontactPreferredLanguage
};

final class PaymentMethodOptionsBancontact extends DTO
{
    #[Required]
    public InvoicePaymentMethodOptionsBancontactPreferredLanguage $preferred_language;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
