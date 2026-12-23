<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsSofortPreferredLanguage, PaymentMethodOptionsSofortSetupFutureUsage};

final class PaymentMethodOptionsSofort extends DTO
{
    public ?PaymentMethodOptionsSofortPreferredLanguage $preferred_language;

    public PaymentMethodOptionsSofortSetupFutureUsage $setup_future_usage;
}
