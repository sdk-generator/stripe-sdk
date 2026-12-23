<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\Enums\PreferredLocale2;

final class PostSetupIntentsBodyPaymentMethodOptionsKlarna extends DTO
{
    public string $currency;

    public PostSetupIntentsBodyPaymentMethodOptionsKlarnaOnDemand $on_demand;

    public PreferredLocale2 $preferred_locale;

    public PostSetupIntentsBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
