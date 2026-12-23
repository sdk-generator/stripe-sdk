<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\Klarna\OnDemand;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\KlarnaPreferredLocale;

final class Klarna extends DTO
{
    public string $currency;

    public OnDemand $on_demand;

    public KlarnaPreferredLocale $preferred_locale;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
