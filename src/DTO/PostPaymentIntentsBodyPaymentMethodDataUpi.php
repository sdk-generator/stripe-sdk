<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyPaymentMethodDataUpi extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodDataUpiMandateOptions $mandate_options;
}
