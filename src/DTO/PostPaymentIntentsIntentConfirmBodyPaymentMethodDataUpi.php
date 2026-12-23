<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodDataUpi extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataUpiMandateOptions $mandate_options;
}
