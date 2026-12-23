<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPix extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPixMandateOptions $mandate_options;
}
