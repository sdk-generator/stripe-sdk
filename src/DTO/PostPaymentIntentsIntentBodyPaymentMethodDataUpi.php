<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyPaymentMethodDataUpi extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodDataUpiMandateOptions $mandate_options;
}
