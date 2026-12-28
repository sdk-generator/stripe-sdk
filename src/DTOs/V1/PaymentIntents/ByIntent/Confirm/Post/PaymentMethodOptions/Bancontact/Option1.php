<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Bancontact;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsBancontactPreferredLanguage;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\BlikSetupFutureUsage;

final class Option1 extends DTO
{
    public InvoicePaymentMethodOptionsBancontactPreferredLanguage $preferred_language;

    public BlikSetupFutureUsage $setup_future_usage;
}
