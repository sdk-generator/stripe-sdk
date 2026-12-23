<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsBancontactPreferredLanguage, PaymentMethodOptionsBancontactSetupFutureUsage};

final class PaymentMethodOptionsBancontact extends DTO
{
    #[Required]
    public PaymentMethodOptionsBancontactPreferredLanguage $preferred_language;

    public PaymentMethodOptionsBancontactSetupFutureUsage $setup_future_usage;
}
