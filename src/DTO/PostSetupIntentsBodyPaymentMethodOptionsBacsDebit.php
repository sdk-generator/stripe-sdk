<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptionsBacsDebit extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsBacsDebitMandateOptions $mandate_options;
}
