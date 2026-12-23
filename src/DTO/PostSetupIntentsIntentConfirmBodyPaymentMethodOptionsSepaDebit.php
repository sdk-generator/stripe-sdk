<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsSepaDebit extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsSepaDebitMandateOptions $mandate_options;
}
