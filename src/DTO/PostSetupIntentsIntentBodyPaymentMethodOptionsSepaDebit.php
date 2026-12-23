<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsSepaDebit extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsSepaDebitMandateOptions $mandate_options;
}
