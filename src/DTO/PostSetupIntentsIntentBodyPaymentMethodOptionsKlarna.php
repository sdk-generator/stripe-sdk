<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\Enums\PreferredLocale2;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsKlarna extends DTO
{
    public string $currency;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsKlarnaOnDemand $on_demand;

    public PreferredLocale2 $preferred_locale;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
