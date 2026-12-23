<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsBacsDebit extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsBacsDebitMandateOptions $mandate_options;
}
