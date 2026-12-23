<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentBodyPaymentMethodDataUpi extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodDataUpiMandateOptions $mandate_options;
}
