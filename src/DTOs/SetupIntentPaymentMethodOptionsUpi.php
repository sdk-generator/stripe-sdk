<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptionsUpi extends DTO
{
    public PaymentMethodOptionsMandateOptionsUpi $mandate_options;
}
