<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentCaptureBodyHooksInputs extends DTO
{
    public PostPaymentIntentsIntentCaptureBodyHooksInputsTax $tax;
}
