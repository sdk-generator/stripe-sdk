<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Bancontact;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Bancontact\Option1PreferredLanguage;

final class Option1 extends DTO
{
    public Option1PreferredLanguage $preferred_language;
}
