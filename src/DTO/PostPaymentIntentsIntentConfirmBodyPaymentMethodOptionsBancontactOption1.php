<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PreferredLanguage, SetupFutureUsage6};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBancontactOption1 extends DTO
{
    public PreferredLanguage $preferred_language;

    public SetupFutureUsage6 $setup_future_usage;
}
