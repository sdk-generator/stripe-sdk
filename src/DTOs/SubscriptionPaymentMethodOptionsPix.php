<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SubscriptionPaymentMethodOptionsPix extends DTO
{
    public int $expires_after_seconds;

    public SubscriptionPaymentMethodOptionsMandateOptionsPix $mandate_options;
}
