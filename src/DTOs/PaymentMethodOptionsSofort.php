<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PreferredLanguage2, SetupFutureUsage3};

final class PaymentMethodOptionsSofort extends DTO
{
    public ?PreferredLanguage2 $preferred_language;

    public SetupFutureUsage3 $setup_future_usage;
}
