<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsBacsDebit extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsBacsDebitMandateOptions $mandate_options;
}
