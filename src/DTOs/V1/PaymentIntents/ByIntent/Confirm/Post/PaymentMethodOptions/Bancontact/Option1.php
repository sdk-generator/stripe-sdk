<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Bancontact;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PreferredLanguage, SetupFutureUsage6};

final class Option1 extends DTO
{
    public PreferredLanguage $preferred_language;

    public SetupFutureUsage6 $setup_future_usage;
}
