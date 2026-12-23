<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodsBodyUpi extends DTO
{
    public PostPaymentMethodsBodyUpiMandateOptions $mandate_options;
}
