<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Subscriptions;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\OnDemand;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\KlarnaPreferredLocale;

final class Klarna extends DTO
{
    public string $currency;

    public OnDemand $on_demand;

    public KlarnaPreferredLocale $preferred_locale;

    public Subscriptions|string $subscriptions;
}
