<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Bancontact;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsBancontactPreferredLanguage;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Bancontact\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    public InvoicePaymentMethodOptionsBancontactPreferredLanguage $preferred_language;

    public Option1SetupFutureUsage $setup_future_usage;
}
