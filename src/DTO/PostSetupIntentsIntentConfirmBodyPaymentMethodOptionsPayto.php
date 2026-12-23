<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPayto extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPaytoMandateOptions $mandate_options;
}
