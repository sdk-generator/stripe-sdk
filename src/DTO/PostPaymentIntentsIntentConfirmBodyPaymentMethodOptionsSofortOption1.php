<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PreferredLanguage3, SetupFutureUsage6};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSofortOption1 extends DTO
{
    public PreferredLanguage3 $preferred_language;

    public SetupFutureUsage6 $setup_future_usage;
}
