<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Bancontact;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PreferredLanguage;

final class Option1 extends DTO
{
    public PreferredLanguage $preferred_language;
}
