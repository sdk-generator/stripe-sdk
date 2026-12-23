<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptionsBlik extends DTO
{
    public SetupIntentPaymentMethodOptionsMandateOptionsBlik $mandate_options;
}
