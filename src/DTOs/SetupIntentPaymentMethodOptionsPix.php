<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptionsPix extends DTO
{
    public PaymentMethodOptionsMandateOptionsPix $mandate_options;
}
