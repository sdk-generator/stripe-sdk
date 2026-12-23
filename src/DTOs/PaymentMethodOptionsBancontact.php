<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PreferredLanguage, SetupFutureUsage3};

final class PaymentMethodOptionsBancontact extends DTO
{
    #[Required]
    public PreferredLanguage $preferred_language;

    public SetupFutureUsage3 $setup_future_usage;
}
