<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage, PaymentMethodDetailsPaymentRecordSofortPreferredLanguage
};

final class PaymentMethodOptionsSofort extends DTO
{
    public ?PaymentMethodDetailsPaymentRecordSofortPreferredLanguage $preferred_language;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
