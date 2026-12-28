<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Bancontact;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsBancontactPreferredLanguage;

final class Option1 extends DTO
{
    public InvoicePaymentMethodOptionsBancontactPreferredLanguage $preferred_language;
}
