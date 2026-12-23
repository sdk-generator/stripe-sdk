<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsPayto extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsPaytoMandateOptions $mandate_options;
}
