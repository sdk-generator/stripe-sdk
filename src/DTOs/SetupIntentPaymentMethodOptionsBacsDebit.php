<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptionsBacsDebit extends DTO
{
    public SetupIntentPaymentMethodOptionsMandateOptionsBacsDebit $mandate_options;
}
