<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\Enums\PreferredLocale2;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarna extends DTO
{
    public string $currency;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaOnDemand $on_demand;

    public PreferredLocale2 $preferred_locale;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
