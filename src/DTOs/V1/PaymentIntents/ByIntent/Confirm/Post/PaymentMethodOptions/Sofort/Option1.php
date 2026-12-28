<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sofort;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\BlikSetupFutureUsage;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sofort\Option1PreferredLanguage;

final class Option1 extends DTO
{
    public Option1PreferredLanguage $preferred_language;

    public BlikSetupFutureUsage $setup_future_usage;
}
