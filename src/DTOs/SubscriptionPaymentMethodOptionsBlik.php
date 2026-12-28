<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SubscriptionPaymentMethodOptionsBlik extends DTO
{
    public SubscriptionPaymentMethodOptionsMandateOptionsBlik $mandate_options;
}
