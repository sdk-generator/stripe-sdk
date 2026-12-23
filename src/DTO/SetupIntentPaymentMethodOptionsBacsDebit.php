<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptionsBacsDebit extends DTO
{
    public SetupIntentPaymentMethodOptionsMandateOptionsBacsDebit $mandate_options;
}
