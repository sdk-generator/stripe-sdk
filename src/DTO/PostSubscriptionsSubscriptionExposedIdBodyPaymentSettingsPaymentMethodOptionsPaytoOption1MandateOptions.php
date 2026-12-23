<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Purpose2;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsPaytoOption1MandateOptions extends DTO
{
    public int $amount;

    public Purpose2 $purpose;
}
